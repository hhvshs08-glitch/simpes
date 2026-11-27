<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesantren extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'subdomain',
        'alamat',
        'telepon',
        'email',
        'logo',
        'midtrans_server_key',
        'midtrans_client_key',
        'midtrans_is_production',
        'wa_provider',
        'wa_api_key',
        'wa_sender_number',
        'status',
        'settings',
    ];

    protected $casts = [
        'midtrans_is_production' => 'boolean',
        'settings' => 'array',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function santris(): HasMany
    {
        return $this->hasMany(Santri::class);
    }

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class);
    }

    public function kamars(): HasMany
    {
        return $this->hasMany(Kamar::class);
    }

    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    public function sppBills(): HasMany
    {
        return $this->hasMany(SppBill::class);
    }
}
