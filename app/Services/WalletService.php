<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\CanteenSale;
use App\Models\CanteenSaleItem;
use App\Models\Santri;
use App\Models\SppBill;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class WalletService
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    /**
     * Top-up saldo santri (Kredit Ledger).
     */
    public function topUp(
        Santri $santri,
        float $amount,
        string $paymentMethod = 'cash',
        ?string $description = null,
        ?User $creator = null,
        ?string $paymentGatewayRef = null
    ): WalletTransaction {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Nominal top-up harus lebih dari 0.");
        }

        return DB::transaction(function () use ($santri, $amount, $paymentMethod, $description, $creator, $paymentGatewayRef) {
            /** @var Wallet $wallet */
            $wallet = Wallet::where('santri_id', $santri->id)->lockForUpdate()->first();

            if (!$wallet) {
                $wallet = Wallet::create([
                    'pesantren_id' => $santri->pesantren_id,
                    'santri_id' => $santri->id,
                    'current_balance' => 0.00,
                    'status' => 'active',
                ]);
            }

            if ($wallet->status !== 'active') {
                throw new RuntimeException("Dompet santri sedang dibekukan / tidak aktif.");
            }

            $balanceBefore = (float) $wallet->current_balance;
            $balanceAfter = $balanceBefore + $amount;

            $referenceNo = 'TOP-' . date('YmdHis') . '-' . strtoupper(Str::random(4));

            $transaction = WalletTransaction::create([
                'pesantren_id' => $santri->pesantren_id,
                'wallet_id' => $wallet->id,
                'santri_id' => $santri->id,
                'reference_no' => $referenceNo,
                'type' => 'credit',
                'category' => 'topup',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $description ?? "Top-up saldo santri a.n {$santri->nama}",
                'payment_method' => $paymentMethod,
                'payment_gateway_ref' => $paymentGatewayRef,
                'payment_status' => 'success',
                'created_by' => $creator?->id ?? auth()->id(),
                'metadata' => [
                    'ip' => request()->ip(),
                    'source' => 'system_topup',
                ],
            ]);

            $wallet->update(['current_balance' => $balanceAfter]);

            AuditLog::record('wallet.topup', $transaction, ['balance' => $balanceBefore], ['balance' => $balanceAfter]);

            // Kirim notifikasi WA ke wali
            if (!empty($santri->no_wa_wali)) {
                $msg = "Assalamu'alaikum Bpk/Ibu {$santri->nama_wali},\nTop-up saldo jajan santri an. *{$santri->nama}* sebesar *Rp " . number_format($amount, 0, ',', '.') . "* berhasil.\nSaldo saat ini: *Rp " . number_format($balanceAfter, 0, ',', '.') . "*.\nTerima kasih.";
                $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
            }

            return $transaction;
        });
    }

    /**
     * Transaksi Belanja Kantin (Debit Ledger POS).
     */
    public function chargeCanteen(
        Santri $santri,
        float $amount,
        string $pin,
        array $items = [],
        ?User $cashier = null
    ): CanteenSale {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Nominal belanja harus lebih dari 0.");
        }

        // 1. Verifikasi PIN Santri
        if (!$santri->verifyPin($pin)) {
            throw new RuntimeException("PIN keamanan transaksi santri salah!");
        }

        // 2. Cek Limit Harian
        $todaySpent = $santri->getTodaySpentAmount();
        $limit = (float) $santri->daily_spending_limit;
        if (($todaySpent + $amount) > $limit) {
            $sisaLimit = max(0, $limit - $todaySpent);
            throw new RuntimeException("Transaksi melebihi limit harian santri! Limit: Rp " . number_format($limit, 0, ',', '.') . ", Terpakai: Rp " . number_format($todaySpent, 0, ',', '.') . ", Sisa: Rp " . number_format($sisaLimit, 0, ',', '.'));
        }

        return DB::transaction(function () use ($santri, $amount, $items, $cashier, $limit) {
            /** @var Wallet $wallet */
            $wallet = Wallet::where('santri_id', $santri->id)->lockForUpdate()->first();

            if (!$wallet || $wallet->status !== 'active') {
                throw new RuntimeException("Dompet santri tidak ditemukan atau sedang dinonaktifkan.");
            }

            $balanceBefore = (float) $wallet->current_balance;

            if ($balanceBefore < $amount) {
                throw new RuntimeException("Saldo dompet santri tidak mencukupi! Saldo saat ini: Rp " . number_format($balanceBefore, 0, ',', '.'));
            }

            $balanceAfter = $balanceBefore - $amount;
            $referenceNo = 'POS-' . date('YmdHis') . '-' . strtoupper(Str::random(4));

            $transaction = WalletTransaction::create([
                'pesantren_id' => $santri->pesantren_id,
                'wallet_id' => $wallet->id,
                'santri_id' => $santri->id,
                'reference_no' => $referenceNo,
                'type' => 'debit',
                'category' => 'canteen',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => "Belanja Kantin Santri a.n {$santri->nama}",
                'payment_method' => 'wallet_deduction',
                'payment_status' => 'success',
                'created_by' => $cashier?->id ?? auth()->id(),
                'metadata' => [
                    'item_count' => count($items),
                    'cashier_id' => $cashier?->id ?? auth()->id(),
                ],
            ]);

            $wallet->update(['current_balance' => $balanceAfter]);

            // Create POS Sale record
            $invoiceNo = 'INV-' . date('YmdHis') . '-' . strtoupper(Str::random(3));
            $sale = CanteenSale::create([
                'pesantren_id' => $santri->pesantren_id,
                'invoice_no' => $invoiceNo,
                'kasir_id' => $cashier?->id ?? auth()->id(),
                'santri_id' => $santri->id,
                'wallet_transaction_id' => $transaction->id,
                'total_amount' => $amount,
                'status' => 'paid',
            ]);

            foreach ($items as $item) {
                CanteenSaleItem::create([
                    'canteen_sale_id' => $sale->id,
                    'item_name' => $item['name'] ?? 'Item Kantin',
                    'qty' => $item['qty'] ?? 1,
                    'unit_price' => $item['price'] ?? $amount,
                    'subtotal' => ($item['qty'] ?? 1) * ($item['price'] ?? $amount),
                ]);
            }

            AuditLog::record('wallet.canteen_charge', $sale, ['balance' => $balanceBefore], ['balance' => $balanceAfter]);

            // Kirim notifikasi WA ke orang tua
            if (!empty($santri->no_wa_wali)) {
                $msg = "Assalamu'alaikum Bpk/Ibu {$santri->nama_wali},\nAnanda *{$santri->nama}* baru saja bertransaksi di Kantin sebesar *Rp " . number_format($amount, 0, ',', '.') . "*.\nSisa saldo saat ini: *Rp " . number_format($balanceAfter, 0, ',', '.') . "*.\n(Limit harian: Rp " . number_format($limit, 0, ',', '.') . ")";
                $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
            }

            return $sale;
        });
    }

    /**
     * Bayar tagihan SPP langsung menggunakan saldo dompet santri.
     */
    public function paySppWithWallet(SppBill $bill, ?User $payer = null): WalletTransaction
    {
        if ($bill->status === 'paid') {
            throw new RuntimeException("Tagihan SPP ini sudah lunas.");
        }

        $santri = $bill->santri;
        $amount = (float) $bill->nominal_tagihan;

        return DB::transaction(function () use ($bill, $santri, $amount, $payer) {
            /** @var Wallet $wallet */
            $wallet = Wallet::where('santri_id', $santri->id)->lockForUpdate()->first();

            if (!$wallet || (float) $wallet->current_balance < $amount) {
                throw new RuntimeException("Saldo dompet tidak mencukupi untuk melunasi SPP (Rp " . number_format($amount, 0, ',', '.') . ").");
            }

            $balanceBefore = (float) $wallet->current_balance;
            $balanceAfter = $balanceBefore - $amount;
            $referenceNo = 'SPP-' . date('YmdHis') . '-' . strtoupper(Str::random(4));

            $transaction = WalletTransaction::create([
                'pesantren_id' => $santri->pesantren_id,
                'wallet_id' => $wallet->id,
                'santri_id' => $santri->id,
                'reference_no' => $referenceNo,
                'type' => 'debit',
                'category' => 'spp_payment',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => "Pembayaran {$bill->tarif->nama_pos} Periode {$bill->month_name} {$bill->periode_tahun}",
                'payment_method' => 'wallet_deduction',
                'payment_status' => 'success',
                'created_by' => $payer?->id ?? auth()->id(),
            ]);

            $wallet->update(['current_balance' => $balanceAfter]);

            $bill->update([
                'status' => 'paid',
                'nominal_terbayar' => $amount,
                'paid_at' => now(),
                'payment_method' => 'Dompet Digital',
                'wallet_transaction_id' => $transaction->id,
            ]);

            AuditLog::record('spp.pay_wallet', $bill, ['status' => 'unpaid'], ['status' => 'paid']);

            if (!empty($santri->no_wa_wali)) {
                $msg = "Alhamdulillah Bpk/Ibu {$santri->nama_wali},\nTagihan *{$bill->tarif->nama_pos}* an. *{$santri->nama}* periode *{$bill->month_name} {$bill->periode_tahun}* senilai *Rp " . number_format($amount, 0, ',', '.') . "* telah LUNAS terpotong dari saldo dompet.\nTerima kasih atas kerja samanya.";
                $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
            }

            return $transaction;
        });
    }
}
