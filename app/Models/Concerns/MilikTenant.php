<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait MilikTenant
{
    protected static function bootMilikTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $query) {
            if (auth()->check()) {
                $query->where($query->qualifyColumn('tenant_id'), auth()->user()->tenant_id);
            }
        });

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->tenant_id = auth()->user()->tenant_id;
            }
        });
    }
}