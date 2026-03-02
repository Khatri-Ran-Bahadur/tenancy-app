<?php

namespace App\Tenant;

class TenantContext
{
    protected ?int $companyId = null;

    public function setCompanyId(int $companyId): void
    {
        $this->companyId = $companyId;
    }

    public function getCompanyId(): ?int
    {
        return $this->companyId;
    }
}
