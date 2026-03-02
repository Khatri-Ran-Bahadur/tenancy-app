<?php

namespace App\Tenant\Scopes;

use App\Tenant\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $tenantContext = app(TenantContext::class);
        $companyId = $tenantContext->getCompanyId();

        if (!$companyId) {
            $builder->whereRaw('1=0');
            return;
        }

        if ($companyId) {
            $builder->where($model->getTable() . '.company_id', $companyId);
        }
    }
}
