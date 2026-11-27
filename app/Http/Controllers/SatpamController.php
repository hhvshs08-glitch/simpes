<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Perizinan;
use App\Services\NotificationService;
use App\Services\PerizinanService;
use Illuminate\Http\Request;

class SatpamController extends Controller
{
    public function __construct(
        protected PerizinanService $perizinanService,
        protected NotificationService $notificationService
    ) {}

    public function gateIndex(Request $request)
    {
        $selectedPass = null;

        if ($request->filled('code')) {
            $code = trim($request->code);
            $selectedPass = Perizinan::with(['santri.kelas', 'santri.kamar', 'pemohon', 'approver'])
                ->where('nomor_surat', $code)
                ->orWhere('qr_token', $code)
                ->first();
        }

        $activeOutPasses = Perizinan::with(['santri.kelas', 'santri.kamar'])
            ->where('status', 'berjalan')
            ->latest('waktu_keluar_aktual')
            ->get();

        $recentGateLogs = Perizinan::with(['santri', 'satpamKeluar', 'satpamKembali'])
            ->whereNotNull('waktu_keluar_aktual')
            ->latest('updated_at')
            ->limit(10)
            ->get();

        return view('satpam.gate', compact('selectedPass', 'activeOutPasses', 'recentGateLogs'));
    }

    public function tapKeluar(Request $request, $id)
    {
        $perizinan = Perizinan::findOrFail($id);

        if ($perizinan->status !== 'disetujui') {
            return back()->with('error', "Status izin santri ini adalah '{$perizinan->status}', belum dapat ditap keluar.");
        }

        $perizinan->markDeparted(auth()->id(), $request->input('catatan'));

        AuditLog::record('gate.depart', $perizinan, ['status' => 'disetujui'], ['status' => 'berjalan']);

        // WA notice
        $santri = $perizinan->santri;
        if (!empty($santri->no_wa_wali)) {
            $msg = "INFO GERBANG: Santri *{$santri->nama}* baru saja tercatat KELUAR dari gerbang pesantren pada " . now()->format('H:i d/m/Y') . ".\nEstimasi kembali: *" . $perizinan->tgl_kembali_rencana->format('H:i d/m/Y') . "*.\nNo. Surat: {$perizinan->nomor_surat}.";
            $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
        }

        return redirect()->route('satpam.gate', ['code' => $perizinan->nomor_surat])
            ->with('success', "TAP KELUAR BERHASIL: Santri {$santri->nama} tercatat meninggalkan gerbang.");
    }

    public function tapKembali(Request $request, $id)
    {
        $perizinan = Perizinan::findOrFail($id);

        if ($perizinan->status !== 'berjalan') {
            return back()->with('error', "Santri belum tercatat keluar dari gerbang.");
        }

        $perizinan->markReturned(auth()->id(), $request->input('catatan'));

        AuditLog::record('gate.return', $perizinan, ['status' => 'berjalan'], ['status' => $perizinan->status]);

        $santri = $perizinan->santri;
        $lateNote = $perizinan->is_terlambat ? " (TERLAMBAT {$perizinan->durasi_terlambat_menit} menit)" : " (Tepat Waktu)";

        if (!empty($santri->no_wa_wali)) {
            $msg = "INFO GERBANG: Santri *{$santri->nama}* telah KEMBALI ke pesantren pada " . now()->format('H:i d/m/Y') . "{$lateNote}.\nTerima kasih telah mematuhi tata tertib pesantren.";
            $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
        }

        $statusMsg = $perizinan->is_terlambat
            ? "PERINGATAN: Santri {$santri->nama} KEMBALI TERLAMBAT {$perizinan->durasi_terlambat_menit} Menit!"
            : "TAP KEMBALI BERHASIL: Santri {$santri->nama} tiba di pesantren tepat waktu.";

        return redirect()->route('satpam.gate', ['code' => $perizinan->nomor_surat])
            ->with($perizinan->is_terlambat ? 'warning' : 'success', $statusMsg);
    }
}
