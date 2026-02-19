<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseOptions\Models;

use Marktic\Product\MerchandiseOptionValues\Models\MerchandiseOptionValues;
use Marktic\Product\Utility\ProductModels;

/**
 * Trait MerchandiseOptionRepositoryTrait
 * @package Marktic\Product\MerchandiseOptions\Models
 */
trait MerchandiseOptionRepositoryTrait
{
    public const RELATION_OPTION_VALUES = 'MerchandiseOptionValues';

    protected function initRelationsProductOptions(): void
    {
        $this->hasMany(
            self::RELATION_OPTION_VALUES,
            ['class' => ProductModels::merchandiseOptionValuesClass(), 'fk' => 'option_id']
        );
    }

    public function findByMerchandise(int $merchandiseId): array
    {
        return $this->findByWhere('merchandise_id = ?', [$merchandiseId]);
    }
}
