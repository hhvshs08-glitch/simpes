<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class PesantrenScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $pesantrenId = static::getCurrentPesantrenId();

        if ($pesantrenId) {
            $builder->where($model->getTable() . '.pesantren_id', $pesantrenId);
        }
    }

    /**
     * Get current active pesantren ID from container or authenticated user.
     */
    public static function getCurrentPesantrenId(): ?int
    {
        if (app()->bound('current_pesantren_id')) {
            return app('current_pesantren_id');
        }

        if (auth()->hasUser()) {
            return auth()->user()->pesantren_id;
        }

        if (session()->has('current_pesantren_id')) {
            return session('current_pesantren_id');
        }

        return null;
    }
}
