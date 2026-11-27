<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Perizinan;
use App\Models\Santri;
use App\Models\SppBill;
use App\Models\WalletTransaction;
use App\Services\PerizinanService;
use App\Services\WalletService;
use Exception;
use Illuminate\Http\Request;

class PortalWaliController extends Controller
{
    public function __construct(
        protected WalletService $walletService,
        protected PerizinanService $perizinanService
    ) {}

    public function index(Request $request)
    {
        $user = auth()->user();

        // Get santris associated with this wali user, or fallback to first santri if admin testing
        $santris = Santri::with(['kelas', 'kamar', 'wallet'])
            ->where('wali_user_id', $user->id)
            ->get();

        if ($santris->isEmpty()) {
            $santris = Santri::with(['kelas', 'kamar', 'wallet'])->limit(3)->get();
        }

        $activeSantriId = $request->input('santri_id', $santris->first()?->id);
        $selectedSantri = $santris->firstWhere('id', $activeSantriId) ?? $santris->first();

        $wallet = $selectedSantri?->wallet;
        $recentTransactions = $selectedSantri
            ? WalletTransaction::where('santri_id', $selectedSantri->id)->latest()->limit(8)->get()
            : collect();

        $tahfidzRecords = $selectedSantri
            ? $selectedSantri->tahfidzRecords()->with('musyrif')->latest('tanggal')->limit(10)->get()
            : collect();

        $sppBills = $selectedSantri
            ? $selectedSantri->sppBills()->with('tarif')->latest('periode_tahun')->latest('periode_bulan')->get()
            : collect();

        $perizinans = $selectedSantri
            ? $selectedSantri->perizinans()->latest()->limit(5)->get()
            : collect();

        $sholatRecords = $selectedSantri
            ? \App\Models\SholatAttendance::where('santri_id', $selectedSantri->id)->latest('tanggal')->latest('id')->limit(8)->get()
            : collect();

        $kedisiplinanRecords = $selectedSantri
            ? \App\Models\PelanggaranPrestasi::where('santri_id', $selectedSantri->id)->latest('tanggal')->latest('id')->limit(8)->get()
            : collect();

        $totalPoinKedisiplinan = $selectedSantri
            ? (int) \App\Models\PelanggaranPrestasi::where('santri_id', $selectedSantri->id)->sum('poin')
            : 0;

        return view('portal.index', compact(
            'santris',
            'selectedSantri',
            'wallet',
            'recentTransactions',
            'tahfidzRecords',
            'sppBills',
            'perizinans',
            'sholatRecords',
            'kedisiplinanRecords',
            'totalPoinKedisiplinan'
        ));
    }

    public function updateLimit(Request $request, $santriId)
    {
        $request->validate([
            'daily_limit' => 'required|numeric|min:5000|max:200000',
        ]);

        $santri = Santri::findOrFail($santriId);
        $oldLimit = $santri->daily_spending_limit;
        $santri->update(['daily_spending_limit' => $request->daily_limit]);

        AuditLog::record('santri.update_limit', $santri, ['limit' => $oldLimit], ['limit' => $request->daily_limit]);

        return back()->with('success', "Limit jajan harian ananda {$santri->nama} berhasil diubah menjadi Rp " . number_format($request->daily_limit, 0, ',', '.') . "!");
    }

    public function paySpp(Request $request, $billId)
    {
        $bill = SppBill::with('santri')->findOrFail($billId);
        $method = $request->input('payment_method', 'wallet');

        try {
            if ($method === 'wallet') {
                $this->walletService->paySppWithWallet($bill, auth()->user());
                return back()->with('success', "Alhamdulillah, pembayaran SPP senilai Rp " . number_format($bill->nominal_tagihan, 0, ',', '.') . " menggunakan dompet santri berhasil!");
            } else {
                // Payment Gateway Simulation (Midtrans VA / QRIS)
                $bill->update([
                    'status' => 'paid',
                    'nominal_terbayar' => $bill->nominal_tagihan,
                    'paid_at' => now(),
                    'payment_method' => 'Midtrans QRIS / VA',
                    'midtrans_order_id' => 'MID-' . date('YmdHis'),
                ]);

                AuditLog::record('spp.pay_gateway_sim', $bill, ['status' => 'unpaid'], ['status' => 'paid']);

                return back()->with('success', "Pembayaran SPP via Payment Gateway berhasil diverifikasi!");
            }
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function storeIzin(Request $request, $santriId)
    {
        $request->validate([
            'kategori' => 'required|in:pulang,keluar_kompleks,sakit,sambangan',
            'alasan' => 'required|string|max:500',
            'tgl_mulai_rencana' => 'required|date',
            'tgl_kembali_rencana' => 'required|date|after:tgl_mulai_rencana',
        ]);

        $santri = Santri::findOrFail($santriId);

        $this->perizinanService->createRequest($santri, auth()->user(), [
            'kategori' => $request->kategori,
            'alasan' => $request->alasan,
            'tgl_mulai_rencana' => $request->tgl_mulai_rencana,
            'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
        ]);

        return back()->with('success', "Permohonan izin keluar/pulang untuk ananda {$santri->nama} berhasil diajukan dan sedang menunggu persetujuan Ustadz/Musyrif.");
    }
}
