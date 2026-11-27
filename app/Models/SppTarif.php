<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SppTarif extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $fillable = [
        'pesantren_id',
        'nama_pos',
        'tingkat',
        'nominal',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
    ];

    public function bills(): HasMany
    {
        return $this->hasMany(SppBill::class);
    }
}
