<?php

namespace App\Traits;

use App\Models\Pesantren;
use App\Scopes\PesantrenScope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToPesantren
{
    /**
     * Boot the BelongsToPesantren trait.
     */
    protected static function bootBelongsToPesantren(): void
    {
        static::addGlobalScope(new PesantrenScope());

        static::creating(function ($model) {
            if (empty($model->pesantren_id)) {
                $tenantId = PesantrenScope::getCurrentPesantrenId();
                if ($tenantId) {
                    $model->pesantren_id = $tenantId;
                }
            }
        });
    }

    /**
     * Relationship to Pesantren.
     */
    public function pesantren(): BelongsTo
    {
        return $this->belongsTo(Pesantren::class, 'pesantren_id');
    }
}
