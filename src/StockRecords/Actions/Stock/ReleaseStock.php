<?php

declare(strict_types=1);

namespace Marktic\Product\StockRecords\Actions\Stock;

use Marktic\Product\StockRecords\Actions\AbstractAction;
use Marktic\Product\StockRecords\Models\StockRecord;

/**
 * Class ReleaseStock
 *
 * Releases previously reserved stock by decrementing the sales counter.
 *
 * @package Marktic\Product\StockRecords\Actions\Stock
 */
class ReleaseStock extends AbstractAction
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

    public function execute(): StockRecord
    {
        $stockRecord = $this->getRepository()->findOrCreateByParent($this->parentType, $this->parentId);

        $stockRecord->sales = max(0, $stockRecord->sales - $this->quantity);
        $stockRecord->save();

        return $stockRecord;
    }
}
