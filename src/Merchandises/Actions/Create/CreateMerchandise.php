<?php

declare(strict_types=1);

namespace Marktic\Product\Merchandises\Actions\Create;

use Bytic\Actions\Behaviours\Entities\CreateRecord;
use Marktic\Product\Merchandises\Actions\AbstractAction;
use Marktic\Product\Merchandises\Models\Merchandise;

/**
 * Class CreateMerchandise
 * @package Marktic\Product\Merchandises\Actions\Create
 */
class CreateMerchandise extends AbstractAction
{
    use CreateRecord;

    protected string $tenantType = '';
    protected int $tenantId = 0;
    protected string $name = '';
    protected string $description = '';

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

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    protected function getRecordData(): array
    {
        return [
            'tenant_type' => $this->tenantType,
            'tenant_id' => $this->tenantId,
            'name' => $this->name,
            'description' => $this->description,
        ];
    }
}
