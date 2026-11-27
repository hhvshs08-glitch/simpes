<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Pesantren;
use App\Models\Santri;
use App\Models\SppBill;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\NotificationService;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService,
        protected WalletService $walletService
    ) {}

    /**
     * Webhook Handler for Midtrans Payment Gateway (QRIS / Virtual Account).
     */
    public function handleMidtransWebhook(Request $request)
    {
        $payload = $request->all();
        Log::info('[Midtrans Webhook Received]:', $payload);

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;
        $paymentType = $payload['payment_type'] ?? 'qris';

        if (!$orderId || !$transactionStatus) {
            return response()->json(['message' => 'Invalid webhook payload'], 400);
        }

        // Verify transaction settlement
        $isSuccess = in_array($transactionStatus, ['settlement', 'capture']);

        if (!$isSuccess) {
            Log::info("[Midtrans Webhook]: Order {$orderId} status is {$transactionStatus}, no action taken.");
            return response()->json(['message' => "Transaction status: {$transactionStatus}"]);
        }

        // 1. Check if Order is an SPP Bill
        $bill = SppBill::where('kode_tagihan', $orderId)
            ->orWhere('midtrans_order_id', $orderId)
            ->first();

        if ($bill) {
            $bill->update([
                'status' => 'paid',
                'nominal_terbayar' => (float) $grossAmount ?: $bill->nominal_tagihan,
                'paid_at' => now(),
                'payment_method' => 'Midtrans (' . strtoupper($paymentType) . ')',
                'midtrans_order_id' => $orderId,
            ]);

            AuditLog::record('spp.webhook_settlement', $bill, ['status' => 'unpaid'], ['status' => 'paid']);

            // Send WhatsApp confirmation to parent
            $santri = $bill->santri;
            if (!empty($santri->no_wa_wali)) {
                $msg = "Alhamdulillah Bpk/Ibu {$santri->nama_wali},\nPembayaran tagihan *{$bill->tarif->nama_pos}* an. *{$santri->nama}* periode *{$bill->month_name} {$bill->periode_tahun}* senilai *Rp " . number_format($bill->nominal_tagihan, 0, ',', '.') . "* via " . strtoupper($paymentType) . " telah DITERIMA dan LUNAS.\nTerima kasih.";
                $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
            }

            return response()->json(['message' => 'SPP bill marked as paid successfully']);
        }

        // 2. Check if Order is a Wallet Top-Up
        $transaction = WalletTransaction::where('reference_no', $orderId)
            ->orWhere('payment_gateway_ref', $orderId)
            ->first();

        if ($transaction && $transaction->payment_status !== 'success') {
            $wallet = $transaction->wallet;
            $balanceBefore = (float) $wallet->current_balance;
            $balanceAfter = $balanceBefore + (float) $transaction->amount;

            $transaction->update([
                'payment_status' => 'success',
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
            ]);

            $wallet->update(['current_balance' => $balanceAfter]);

            AuditLog::record('wallet.webhook_topup', $transaction, ['balance' => $balanceBefore], ['balance' => $balanceAfter]);

            $santri = $transaction->santri;
            if (!empty($santri->no_wa_wali)) {
                $msg = "Assalamu'alaikum Bpk/Ibu {$santri->nama_wali},\nTop-up saldo dompet an. *{$santri->nama}* senilai *Rp " . number_format($transaction->amount, 0, ',', '.') . "* via " . strtoupper($paymentType) . " berhasil diverifikasi.\nSaldo saat ini: *Rp " . number_format($balanceAfter, 0, ',', '.') . "*.";
                $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
            }

            return response()->json(['message' => 'Wallet top-up processed successfully']);
        }

        return response()->json(['message' => 'Webhook received but order ID was not found'], 404);
    }

    /**
     * Interactive Simulator for Midtrans Payment Gateway.
     */
    public function simulatePayment(Request $request, $billId)
    {
        $bill = SppBill::with(['santri', 'tarif'])->findOrFail($billId);

        $fakePaymentType = $request->input('payment_type', 'qris');
        $simulatedOrderId = 'MID-SIM-' . date('YmdHis');

        $bill->update([
            'status' => 'paid',
            'nominal_terbayar' => $bill->nominal_tagihan,
            'paid_at' => now(),
            'payment_method' => 'Midtrans Simulator (' . strtoupper($fakePaymentType) . ')',
            'midtrans_order_id' => $simulatedOrderId,
        ]);

        AuditLog::record('spp.simulator_pay', $bill, ['status' => 'unpaid'], ['status' => 'paid']);

        // WA notice
        $santri = $bill->santri;
        if (!empty($santri->no_wa_wali)) {
            $msg = "Alhamdulillah Bpk/Ibu {$santri->nama_wali},\nPembayaran tagihan *{$bill->tarif->nama_pos}* an. *{$santri->nama}* senilai *Rp " . number_format($bill->nominal_tagihan, 0, ',', '.') . "* via " . strtoupper($fakePaymentType) . " berhasil diverifikasi otomatis oleh sistem.\nTerima kasih.";
            $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
        }

        return back()->with('success', "Simulasi pembayaran Midtrans ({$fakePaymentType}) untuk tagihan {$bill->kode_tagihan} BERHASIL diverifikasi!");
    }
}
