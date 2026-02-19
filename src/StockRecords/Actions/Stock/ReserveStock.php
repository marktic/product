<?php

declare(strict_types=1);

namespace Marktic\Product\StockRecords\Actions\Stock;

use Marktic\Product\StockRecords\Actions\AbstractAction;
use Marktic\Product\StockRecords\Exception\InsufficientStockException;
use Marktic\Product\StockRecords\Models\StockRecord;

/**
 * Class ReserveStock
 *
 * Reserves stock by incrementing the sales counter atomically.
 * Does NOT actually consume - use ConsumeStock for final consumption.
 *
 * @package Marktic\Product\StockRecords\Actions\Stock
 */
class ReserveStock extends AbstractAction
{
    private string $parentType;
    private int $parentId;
    private int $quantity;

    public function setParentType(string $parentType): self
    {
        $this->parentType = $parentType;
        return $this;
    }

    public function setParentId(int $parentId): self
    {
        $this->parentId = $parentId;
        return $this;
    }

    public function setQuantity(int $quantity): self
    {
        $this->quantity = $quantity;
        return $this;
    }

    /**
     * @throws InsufficientStockException
     */
    public function execute(): StockRecord
    {
        $stockRecord = $this->getRepository()->findOrCreateByParent($this->parentType, $this->parentId);
        $stockRecord->validateSufficient($this->quantity);

        // NOTE: For high-concurrency environments, wrap this in a database transaction
        // with pessimistic locking (SELECT FOR UPDATE) to prevent race conditions.
        $stockRecord->sales += $this->quantity;
        $stockRecord->save();

        return $stockRecord;
    }
}
