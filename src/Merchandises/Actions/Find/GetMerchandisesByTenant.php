<?php

declare(strict_types=1);

namespace Marktic\Product\Merchandises\Actions\Find;

use Bytic\Actions\Behaviours\Entities\FindRecords;
use Bytic\Actions\Behaviours\HasSubject\HasSubject;
use Marktic\Product\Merchandises\Actions\AbstractAction;

/**
 * Class GetMerchandisesByTenant
 * @package Marktic\Product\Merchandises\Actions\Find
 */
class GetMerchandisesByTenant extends AbstractAction
{
    use HasSubject;
    use FindRecords;

    protected string $tenantType = '';
    protected int $tenantId = 0;

    public function setTenantType(string $tenantType): self
    {
        $this->tenantType = $tenantType;
        return $this;
    }

    public function setTenantId(int $tenantId): self
    {
        $this->tenantId = $tenantId;
        return $this;
    }

    protected function findParams(): array
    {
        return [
            'where' => [
                ['tenant_type = ?', $this->tenantType],
                ['tenant_id = ?', $this->tenantId],
            ],
        ];
    }
}
