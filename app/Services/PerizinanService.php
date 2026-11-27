<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Perizinan;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Support\Str;

class PerizinanService
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    /**
     * Ajukan perizinan baru oleh wali atau ustadz.
     */
    public function createRequest(Santri $santri, User $requester, array $data): Perizinan
    {
        $nomorSurat = 'SJ-' . date('Ym') . '-' . strtoupper(Str::random(5));
        $qrToken = 'PASS-' . Str::uuid()->toString();

        $perizinan = Perizinan::create([
            'pesantren_id' => $santri->pesantren_id,
            'santri_id' => $santri->id,
            'diajukan_oleh' => $requester->id,
            'nomor_surat' => $nomorSurat,
            'qr_token' => $qrToken,
            'kategori' => $data['kategori'],
            'alasan' => $data['alasan'],
            'tgl_mulai_rencana' => $data['tgl_mulai_rencana'],
            'tgl_kembali_rencana' => $data['tgl_kembali_rencana'],
            'status' => 'pending',
        ]);

        AuditLog::record('perizinan.create', $perizinan, null, $perizinan->toArray());

        return $perizinan;
    }

    /**
     * Setujui izin oleh Musyrif.
     */
    public function approve(Perizinan $perizinan, User $approver): Perizinan
    {
        $perizinan->update([
            'status' => 'disetujui',
            'disetujui_oleh' => $approver->id,
            'tgl_disetujui' => now(),
        ]);

        AuditLog::record('perizinan.approve', $perizinan, ['status' => 'pending'], ['status' => 'disetujui']);

        // Kirim link surat jalan QR ke nomor WA wali
        $santri = $perizinan->santri;
        if (!empty($santri->no_wa_wali)) {
            $msg = "Assalamu'alaikum Bpk/Ibu {$santri->nama_wali},\nPermohonan izin santri *{$santri->nama}* ({$perizinan->kategori}) telah DISETUJUI oleh Ustadz {$approver->name}.\nNo. Surat: *{$perizinan->nomor_surat}*.\nHarap perlihatkan QR Surat Jalan ini kepada Satpam di pos gerbang pesantren.";
            $this->notificationService->sendWhatsApp($santri->no_wa_wali, $msg, $santri->pesantren);
        }

        return $perizinan;
    }

    /**
     * Tolak izin oleh Musyrif.
     */
    public function reject(Perizinan $perizinan, User $approver, ?string $reason = null): Perizinan
    {
        $perizinan->update([
            'status' => 'ditolak',
            'disetujui_oleh' => $approver->id,
            'tgl_disetujui' => now(),
            'catatan_satpam' => $reason ? "Ditolak: {$reason}" : "Izin ditolak",
        ]);

        AuditLog::record('perizinan.reject', $perizinan, ['status' => 'pending'], ['status' => 'ditolak']);

        return $perizinan;
    }

    /**
     * Temukan surat jalan berdasarkan scan QR Token.
     */
    public function verifyGatePass(string $qrToken): ?Perizinan
    {
        return Perizinan::with(['santri.kamar', 'santri.kelas', 'pemohon', 'approver'])
            ->where('qr_token', trim($qrToken))
            ->first();
    }
}
