<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WalletTransaction extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $fillable = [
        'pesantren_id',
        'wallet_id',
        'santri_id',
        'reference_no',
        'type',
        'category',
        'amount',
        'balance_before',
        'balance_after',
        'description',
        'payment_method',
        'payment_gateway_ref',
        'payment_status',
        'created_by',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'metadata' => 'array',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function canteenSale(): HasOne
    {
        return $this->hasOne(CanteenSale::class);
    }
}
