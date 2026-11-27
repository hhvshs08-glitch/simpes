<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TahfidzRecord extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $fillable = [
        'pesantren_id',
        'santri_id',
        'musyrif_id',
        'tanggal',
        'jenis',
        'surah_mulai',
        'ayat_mulai',
        'surah_selesai',
        'ayat_selesai',
        'juz',
        'total_halaman',
        'predikat',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total_halaman' => 'decimal:2',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function musyrif(): BelongsTo
    {
        return $this->belongsTo(User::class, 'musyrif_id');
    }

    public function getPredikatBadgeAttribute(): string
    {
        return match ($this->predikat) {
            'mumtaz' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'jayyid_jiddan' => 'bg-blue-100 text-blue-800 border-blue-300',
            'jayyid' => 'bg-teal-100 text-teal-800 border-teal-300',
            'maqbul' => 'bg-amber-100 text-amber-800 border-amber-300',
            default => 'bg-rose-100 text-rose-800 border-rose-300',
        };
    }

    public function getPredikatLabelAttribute(): string
    {
        return match ($this->predikat) {
            'mumtaz' => 'Mumtaz (Istimewa - A+)',
            'jayyid_jiddan' => 'Jayyid Jiddan (Sangat Baik - A)',
            'jayyid' => 'Jayyid (Baik - B)',
            'maqbul' => 'Maqbul (Cukup - C)',
            default => 'Dhaif (Kurang Lancar - D)',
        };
    }
}
