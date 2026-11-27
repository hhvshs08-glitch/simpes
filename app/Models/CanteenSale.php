<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CanteenSale extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $fillable = [
        'pesantren_id',
        'invoice_no',
        'kasir_id',
        'santri_id',
        'wallet_transaction_id',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function walletTransaction(): BelongsTo
    {
        return $this->belongsTo(WalletTransaction::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CanteenSaleItem::class);
    }
}
