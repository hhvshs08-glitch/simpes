<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perizinan extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $fillable = [
        'pesantren_id',
        'santri_id',
        'diajukan_oleh',
        'nomor_surat',
        'qr_token',
        'kategori',
        'alasan',
        'tgl_mulai_rencana',
        'tgl_kembali_rencana',
        'status',
        'disetujui_oleh',
        'tgl_disetujui',
        'satpam_keluar_id',
        'waktu_keluar_aktual',
        'satpam_kembali_id',
        'waktu_kembali_aktual',
        'is_terlambat',
        'durasi_terlambat_menit',
        'catatan_satpam',
    ];

    protected $casts = [
        'tgl_mulai_rencana' => 'datetime',
        'tgl_kembali_rencana' => 'datetime',
        'tgl_disetujui' => 'datetime',
        'waktu_keluar_aktual' => 'datetime',
        'waktu_kembali_aktual' => 'datetime',
        'is_terlambat' => 'boolean',
        'durasi_terlambat_menit' => 'integer',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diajukan_oleh');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function satpamKeluar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'satpam_keluar_id');
    }

    public function satpamKembali(): BelongsTo
    {
        return $this->belongsTo(User::class, 'satpam_kembali_id');
    }

    /**
     * Mark santri departed gate.
     */
    public function markDeparted(int $satpamId, ?string $catatan = null): void
    {
        $this->update([
            'status' => 'berjalan',
            'satpam_keluar_id' => $satpamId,
            'waktu_keluar_aktual' => now(),
            'catatan_satpam' => $catatan ? ($this->catatan_satpam ? $this->catatan_satpam . ' | ' . $catatan : $catatan) : $this->catatan_satpam,
        ]);
    }

    /**
     * Mark santri returned gate with automatic late calculation.
     */
    public function markReturned(int $satpamId, ?string $catatan = null): void
    {
        $now = now();
        $isLate = false;
        $lateMinutes = 0;

        if ($now->greaterThan($this->tgl_kembali_rencana)) {
            $isLate = true;
            $lateMinutes = $this->tgl_kembali_rencana->diffInMinutes($now);
        }

        $this->update([
            'status' => $isLate ? 'terlambat' : 'kembali',
            'satpam_kembali_id' => $satpamId,
            'waktu_kembali_aktual' => $now,
            'is_terlambat' => $isLate,
            'durasi_terlambat_menit' => $lateMinutes,
            'catatan_satpam' => $catatan ? ($this->catatan_satpam ? $this->catatan_satpam . ' | ' . $catatan : $catatan) : $this->catatan_satpam,
        ]);
    }
}
