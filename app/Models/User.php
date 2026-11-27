<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'pesantren_id',
        'name',
        'email',
        'phone',
        'password',
        'role',
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function pesantren(): BelongsTo
    {
        return $this->belongsTo(Pesantren::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isBendahara(): bool
    {
        return $this->role === 'bendahara';
    }

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function isMusyrif(): bool
    {
        return $this->role === 'musyrif';
    }

    public function isSatpam(): bool
    {
        return $this->role === 'satpam';
    }

    public function isWaliSantri(): bool
    {
        return $this->role === 'wali_santri';
    }

    public function santris(): HasMany
    {
        return $this->hasMany(Santri::class, 'wali_user_id');
    }

    public function tahfidzRecords(): HasMany
    {
        return $this->hasMany(TahfidzRecord::class, 'musyrif_id');
    }

    public function canteenSales(): HasMany
    {
        return $this->hasMany(CanteenSale::class, 'kasir_id');
    }
}
