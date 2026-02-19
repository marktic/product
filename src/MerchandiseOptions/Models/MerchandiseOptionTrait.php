<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseOptions\Models;

/**
 * Trait MerchandiseOptionTrait
 * @package Marktic\Product\MerchandiseOptions\Models
 */
trait MerchandiseOptionTrait
{
    protected int $merchandise_id = 0;
    protected string $name = '';
    protected int $sales = 0;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getMerchandiseId(): int
    {
        return $this->merchandise_id;
    }

    public function setMerchandiseId(int $merchandiseId): self
    {
        $this->merchandise_id = $merchandiseId;
        return $this;
    }

    public function getSales(): int
    {
        return $this->sales;
    }
}
