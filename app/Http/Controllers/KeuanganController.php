<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\SppBill;
use App\Models\SppTarif;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\NotificationService;
use App\Services\WalletService;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function __construct(
        protected WalletService $walletService,
        protected NotificationService $notificationService
    ) {}

    public function dashboard()
    {
        $totalWalletBalance = Wallet::sum('current_balance');
        $totalSppUnpaid = SppBill::where('status', 'unpaid')->sum('nominal_tagihan');
        $totalSppPaidThisMonth = SppBill::where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('nominal_terbayar');
        $canteenTurnoverToday = WalletTransaction::where('type', 'debit')
            ->where('category', 'canteen')
            ->whereDate('created_at', today())
            ->sum('amount');

        $latestTransactions = WalletTransaction::with(['santri', 'creator'])->latest()->limit(10)->get();
        $unpaidBills = SppBill::with(['santri.kelas', 'tarif'])->where('status', 'unpaid')->limit(5)->get();

        return view('keuangan.dashboard', compact(
            'totalWalletBalance',
            'totalSppUnpaid',
            'totalSppPaidThisMonth',
            'canteenTurnoverToday',
            'latestTransactions',
            'unpaidBills'
        ));
    }

    public function sppList(Request $request)
    {
        $query = SppBill::with(['santri.kelas', 'tarif']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('bulan')) {
            $query->where('periode_bulan', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->where('periode_tahun', $request->tahun);
        }

        $bills = $query->latest('id')->paginate(15);
        $tarifs = SppTarif::all();
        $kelasList = Kelas::all();

        return view('keuangan.spp.index', compact('bills', 'tarifs', 'kelasList'));
    }

    public function generateSpp(Request $request)
    {
        $validated = $request->validate([
            'spp_tarif_id' => 'required|exists:spp_tarifs,id',
            'periode_bulan' => 'required|integer|between:1,12',
            'periode_tahun' => 'required|integer|min:2025',
            'due_date' => 'required|date',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $tarif = SppTarif::findOrFail($validated['spp_tarif_id']);

        $santriQuery = Santri::where('status', 'aktif');
        if (!empty($validated['kelas_id'])) {
            $santriQuery->where('kelas_id', $validated['kelas_id']);
        }
        $santris = $santriQuery->get();

        $generated = 0;
        foreach ($santris as $santri) {
            $exists = SppBill::where('santri_id', $santri->id)
                ->where('spp_tarif_id', $tarif->id)
                ->where('periode_bulan', $validated['periode_bulan'])
                ->where('periode_tahun', $validated['periode_tahun'])
                ->exists();

            if (!$exists) {
                $kode = 'SPP-' . $validated['periode_tahun'] . str_pad($validated['periode_bulan'], 2, '0', STR_PAD_LEFT) . '-' . str_pad($santri->id, 4, '0', STR_PAD_LEFT);

                SppBill::create([
                    'pesantren_id' => $santri->pesantren_id,
                    'santri_id' => $santri->id,
                    'spp_tarif_id' => $tarif->id,
                    'kode_tagihan' => $kode,
                    'periode_bulan' => $validated['periode_bulan'],
                    'periode_tahun' => $validated['periode_tahun'],
                    'nominal_tagihan' => $tarif->nominal,
                    'nominal_terbayar' => 0.00,
                    'status' => 'unpaid',
                    'due_date' => $validated['due_date'],
                ]);
                $generated++;
            }
        }

        AuditLog::record('spp.generate_batch', null, null, ['tarif_id' => $tarif->id, 'count' => $generated]);

        return redirect()->route('keuangan.spp.index')->with('success', "Berhasil men-generate {$generated} tagihan SPP!");
    }

    public function sendReminder($billId)
    {
        $bill = SppBill::with(['santri', 'tarif'])->findOrFail($billId);
        $santri = $bill->santri;

        if (empty($santri->no_wa_wali)) {
            return back()->with('error', "Nomor WhatsApp wali santri tidak tersedia.");
        }

        $message = "Assalamu'alaikum Bpk/Ibu {$santri->nama_wali},\nPengingat pembayaran tagihan *{$bill->tarif->nama_pos}* an. *{$santri->nama}* (NIS: {$santri->nis}) periode *{$bill->month_name} {$bill->periode_tahun}* senilai *Rp " . number_format($bill->nominal_tagihan, 0, ',', '.') . "*.\nJatuh tempo: *" . $bill->due_date->format('d/m/Y') . "*.\nPembayaran dapat dilakukan melalui transfer rekening atau dompet digital SIMPES.\nTerima kasih.";

        $this->notificationService->sendWhatsApp($santri->no_wa_wali, $message, $santri->pesantren);

        $bill->update(['wa_reminder_sent_at' => now()]);

        return back()->with('success', "Pesan pengingat tagihan WhatsApp berhasil dikirim ke {$santri->no_wa_wali}!");
    }

    public function walletList(Request $request)
    {
        $query = Wallet::with(['santri.kelas', 'transactions' => fn($q) => $q->latest()->limit(5)]);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('santri', function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('nis', 'like', "%{$q}%");
            });
        }

        $wallets = $query->paginate(15);
        $recentTransactions = WalletTransaction::with(['santri', 'creator'])->latest()->paginate(15, ['*'], 'trx_page');

        return view('keuangan.wallet.index', compact('wallets', 'recentTransactions'));
    }

    public function topupWallet(Request $request)
    {
        $validated = $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'amount' => 'required|numeric|min:5000',
            'payment_method' => 'required|in:cash,midtrans_qris,midtrans_va,transfer_manual',
            'description' => 'nullable|string',
        ]);

        $santri = Santri::findOrFail($validated['santri_id']);

        $trx = $this->walletService->topUp(
            $santri,
            (float) $validated['amount'],
            $validated['payment_method'],
            $validated['description'],
            auth()->user()
        );

        return redirect()->route('keuangan.wallet.index')->with('success', "Top-up saldo santri {$santri->nama} senilai Rp " . number_format($trx->amount, 0, ',', '.') . " berhasil!");
    }

    public function laporanKas(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $transactions = WalletTransaction::with(['santri.kelas', 'creator'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest('id')
            ->get();

        $totalKredit = $transactions->where('type', 'credit')->sum('amount');
        $totalDebit = $transactions->where('type', 'debit')->sum('amount');
        $totalSaldoTersimpan = Wallet::sum('current_balance');

        return view('keuangan.laporan-kas', compact(
            'transactions',
            'startDate',
            'endDate',
            'totalKredit',
            'totalDebit',
            'totalSaldoTersimpan'
        ));
    }

    public function laporanSpp(Request $request)
    {
        $tahun = $request->input('tahun', (int) date('Y'));
        $bulan = $request->input('bulan');
        $kelasId = $request->input('kelas_id');

        $kelasList = Kelas::orderBy('nama')->get();

        $query = SppBill::with(['santri.kelas', 'tarif'])
            ->where('periode_tahun', $tahun);

        if ($bulan) {
            $query->where('periode_bulan', $bulan);
        }

        if ($kelasId) {
            $query->whereHas('santri', function ($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        }

        $bills = $query->orderBy('periode_bulan')->get();

        $totalNominal = $bills->sum('nominal_tagihan');
        $totalTerbayar = $bills->where('status', 'paid')->sum('nominal_terbayar');
        $totalTunggakan = $bills->where('status', 'unpaid')->sum('nominal_tagihan');
        $persentase = $totalNominal > 0 ? round(($totalTerbayar / $totalNominal) * 100, 1) : 0;

        return view('keuangan.laporan-spp', compact(
            'bills',
            'tahun',
            'bulan',
            'kelasId',
            'kelasList',
            'totalNominal',
            'totalTerbayar',
            'totalTunggakan',
            'persentase'
        ));
    }
}

