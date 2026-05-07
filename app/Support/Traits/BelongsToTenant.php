<?php

namespace App\Support\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Trait BelongsToTenant
 *
 * Préparation à un futur multi-tenant SaaS (V2). En V1 mono-tenant,
 * ce trait alimente automatiquement tenant_id avec config('dwc.tenant.default_id').
 * En V2, l'activation de stancl/tenancy remplacera la résolution sans
 * toucher aux modèles.
 */
trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::creating(function (Model $model) {
            if (empty($model->tenant_id)) {
                $model->tenant_id = static::resolveTenantId();
            }
        });

        static::addGlobalScope('tenant', function (Builder $builder) {
            $builder->where($builder->getModel()->getTable() . '.tenant_id', static::resolveTenantId());
        });
    }

    protected static function resolveTenantId(): int
    {
        // V1 : tenant unique. V2 : récupérer depuis tenancy()->tenant->id
        return (int) config('dwc.tenant.default_id', 1);
    }
}
