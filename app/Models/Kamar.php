<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $fillable = [
        'pesantren_id',
        'nama',
        'gedung',
        'kapasitas',
        'musyrif_id',
    ];

    public function musyrif(): BelongsTo
    {
        return $this->belongsTo(User::class, 'musyrif_id');
    }

    public function santris(): HasMany
    {
        return $this->hasMany(Santri::class);
    }
}
