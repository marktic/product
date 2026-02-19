<?php

declare(strict_types=1);

namespace Marktic\Product\StockRecords\Models;

/**
 * Trait StockRecordRepositoryTrait
 * @package Marktic\Product\StockRecords\Models
 */
trait StockRecordRepositoryTrait
{
    public function findByParent(string $parentType, int $parentId): ?StockRecord
    {
        return $this->findOneByWhere(
            'parent_type = ? AND parent_id = ?',
            [$parentType, $parentId]
        );
    }

    public function findOrCreateByParent(string $parentType, int $parentId): StockRecord
    {
        $record = $this->findByParent($parentType, $parentId);

        if (null === $record) {
            /** @var StockRecord $record */
            $record = $this->getNew([
                'parent_type' => $parentType,
                'parent_id' => $parentId,
                'stock' => 0,
                'sales' => 0,
            ]);
            $record->insert();
        }

        return $record;
    }
}
