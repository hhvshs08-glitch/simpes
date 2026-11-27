<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $fillable = [
        'pesantren_id',
        'santri_id',
        'current_balance',
        'status',
    ];

    protected $casts = [
        'current_balance' => 'decimal:2',
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class)->latest();
    }

    /**
     * Re-calculate balance strictly from ledger to guarantee consistency.
     */
    public function recalculateBalance(): float
    {
        $credits = (float) $this->transactions()->where('type', 'credit')->where('payment_status', 'success')->sum('amount');
        $debits = (float) $this->transactions()->where('type', 'debit')->where('payment_status', 'success')->sum('amount');
        $ledgerBalance = $credits - $debits;

        $this->update(['current_balance' => $ledgerBalance]);
        return $ledgerBalance;
    }
}
