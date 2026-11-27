<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SholatAttendance extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $fillable = [
        'pesantren_id',
        'santri_id',
        'pencatat_id',
        'tanggal',
        'waktu_sholat',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pencatat_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'masbuk' => 'bg-amber-100 text-amber-800 border-amber-300',
            'sakit' => 'bg-blue-100 text-blue-800 border-blue-300',
            'izin' => 'bg-purple-100 text-purple-800 border-purple-300',
            default => 'bg-rose-100 text-rose-800 border-rose-300', // alpa
        };
    }
}
