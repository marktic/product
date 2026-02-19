<?php

declare(strict_types=1);

namespace Marktic\Product\StockRecords\Models;

use Marktic\Product\StockRecords\Exception\InsufficientStockException;

/**
 * Trait StockRecordTrait
 * @package Marktic\Product\StockRecords\Models
 */
trait StockRecordTrait
{
    protected string $parent_type = '';
    protected int $parent_id = 0;
    protected int $stock = 0;
    protected int $sales = 0;

    public function getParentType(): string
    {
        return $this->parent_type;
    }

    public function setParentType(string $parentType): self
    {
        $this->parent_type = $parentType;
        return $this;
    }

    public function getParentId(): int
    {
        return $this->parent_id;
    }

    public function setParentId(int $parentId): self
    {
        $this->parent_id = $parentId;
        return $this;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function setStock(int $stock): self
    {
        $this->stock = $stock;
        return $this;
    }

    public function getSales(): int
    {
        return $this->sales;
    }

    public function setSales(int $sales): self
    {
        $this->sales = $sales;
        return $this;
    }

    public function getAvailableStock(): int
    {
        return max(0, $this->stock - $this->sales);
    }

    /**
     * @throws InsufficientStockException
     */
    public function validateSufficient(int $quantity): void
    {
        if ($this->getAvailableStock() < $quantity) {
            throw new InsufficientStockException(
                sprintf(
                    'Insufficient stock: requested %d but only %d available.',
                    $quantity,
                    $this->getAvailableStock()
                )
            );
        }
    }
}
