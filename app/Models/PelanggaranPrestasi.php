<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PelanggaranPrestasi extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $table = 'pelanggaran_prestasis';

    protected $fillable = [
        'pesantren_id',
        'santri_id',
        'pencatat_id',
        'kategori',
        'nama_kegiatan',
        'poin',
        'tindakan_hukuman',
        'tanggal',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'poin' => 'integer',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pencatat_id');
    }
}
