<?php

declare(strict_types=1);

namespace Marktic\Product\Merchandises\Models;

/**
 * Trait MerchandiseTrait
 * @package Marktic\Product\Merchandises\Models
 */
trait MerchandiseTrait
{
    protected string $tenant_type = '';
    protected int $tenant_id = 0;
    protected string $name = '';
    protected string $description = '';
    protected ?string $date_start = null;
    protected ?string $date_end = null;
    protected int $quantity = 0;
    protected int $cart_quantity_max = 0;
    protected int $sales = 0;
    protected ?string $options = null;
    protected ?string $metadata = null;
    protected ?int $sort_order = null;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getTenantType(): string
    {
        return $this->tenant_type;
    }

    public function setTenantType(string $tenantType): self
    {
        $this->tenant_type = $tenantType;
        return $this;
    }

    public function getTenantId(): int
    {
        return $this->tenant_id;
    }

    public function setTenantId(int $tenantId): self
    {
        $this->tenant_id = $tenantId;
        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): self
    {
        $this->quantity = $quantity;
        return $this;
    }

    public function getCartQuantityMax(): int
    {
        return $this->cart_quantity_max;
    }

    public function getSales(): int
    {
        return $this->sales;
    }

    public function getMetadata(): ?array
    {
        if (empty($this->metadata)) {
            return null;
        }
        return json_decode($this->metadata, true);
    }

    public function setMetadata(array $metadata): self
    {
        $this->metadata = json_encode($metadata);
        return $this;
    }
}
