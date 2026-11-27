<?php

namespace App\Models;

use App\Traits\BelongsToPesantren;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Hash;

class Santri extends Model
{
    use HasFactory, BelongsToPesantren;

    protected $fillable = [
        'pesantren_id',
        'nis',
        'nisn',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'kelas_id',
        'kamar_id',
        'foto',
        'status',
        'rfid_card_id',
        'qr_code_token',
        'pin_hash',
        'daily_spending_limit',
        'wali_user_id',
        'nama_wali',
        'no_wa_wali',
        'hubungan_wali',
    ];

    protected $hidden = [
        'pin_hash',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'daily_spending_limit' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function ($santri) {
            if (empty($santri->qr_code_token)) {
                $santri->qr_code_token = 'QR-' . strtoupper(bin2hex(random_bytes(6)));
            }
            if (empty($santri->pin_hash)) {
                $santri->pin_hash = Hash::make('1234');
            }
        });
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function wali(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wali_user_id');
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function sppBills(): HasMany
    {
        return $this->hasMany(SppBill::class);
    }

    public function tahfidzRecords(): HasMany
    {
        return $this->hasMany(TahfidzRecord::class);
    }

    public function perizinans(): HasMany
    {
        return $this->hasMany(Perizinan::class);
    }

    public function pelanggaranPrestasis(): HasMany
    {
        return $this->hasMany(PelanggaranPrestasi::class);
    }

    public function sholatAttendances(): HasMany
    {
        return $this->hasMany(SholatAttendance::class);
    }

    /**
     * Verify POS PIN.
     */
    public function verifyPin(string $pin): bool
    {
        return Hash::check($pin, $this->pin_hash);
    }

    /**
     * Set/update transaction PIN.
     */
    public function setPin(string $pin): void
    {
        $this->update(['pin_hash' => Hash::make($pin)]);
    }

    /**
     * Get total spent amount today at canteen.
     */
    public function getTodaySpentAmount(): float
    {
        return (float) $this->walletTransactions()
            ->where('type', 'debit')
            ->where('category', 'canteen')
            ->whereDate('created_at', today())
            ->sum('amount');
    }

    /**
     * Remaining spending allowance for today.
     */
    public function getRemainingDailyLimit(): float
    {
        $spent = $this->getTodaySpentAmount();
        $limit = (float) $this->daily_spending_limit;
        return max(0, $limit - $spent);
    }
}
