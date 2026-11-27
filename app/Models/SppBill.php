<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SppBill extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $fillable = [
        'pesantren_id',
        'santri_id',
        'spp_tarif_id',
        'kode_tagihan',
        'periode_bulan',
        'periode_tahun',
        'nominal_tagihan',
        'nominal_terbayar',
        'status',
        'due_date',
        'paid_at',
        'payment_method',
        'wallet_transaction_id',
        'midtrans_order_id',
        'wa_reminder_sent_at',
    ];

    protected $casts = [
        'nominal_tagihan' => 'decimal:2',
        'nominal_terbayar' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'wa_reminder_sent_at' => 'datetime',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function tarif(): BelongsTo
    {
        return $this->belongsTo(SppTarif::class, 'spp_tarif_id');
    }

    public function walletTransaction(): BelongsTo
    {
        return $this->belongsTo(WalletTransaction::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function getMonthNameAttribute(): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return $months[$this->periode_bulan] ?? (string)$this->periode_bulan;
    }
}
