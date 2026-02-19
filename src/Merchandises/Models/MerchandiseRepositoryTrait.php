<?php

declare(strict_types=1);

namespace Marktic\Product\Merchandises\Models;

use Marktic\Product\MerchandiseOptions\Models\MerchandiseOptions;
use Marktic\Product\MerchandiseVariations\Models\MerchandiseVariations;
use Marktic\Product\StockRecords\Models\StockRecords;
use Marktic\Product\Utility\ProductModels;

/**
 * Trait MerchandiseRepositoryTrait
 * @package Marktic\Product\Merchandises\Models
 */
trait MerchandiseRepositoryTrait
{
    public const RELATION_OPTIONS = 'MerchandiseOptions';
    public const RELATION_VARIATIONS = 'MerchandiseVariations';

    protected function initRelationsProduct(): void
    {
        $this->initRelationsProductOptions();
        $this->initRelationsProductVariations();
    }

    protected function initRelationsProductOptions(): void
    {
        $this->hasMany(
            self::RELATION_OPTIONS,
            ['class' => ProductModels::merchandiseOptionsClass(), 'fk' => 'merchandise_id']
        );
    }

    protected function initRelationsProductVariations(): void
    {
        $this->hasMany(
            self::RELATION_VARIATIONS,
            ['class' => ProductModels::merchandiseVariationsClass(), 'fk' => 'merchandise_id']
        );
    }

    public function findByTenant(string $tenantType, int $tenantId): array
    {
        return $this->findByWhere(
            'tenant_type = ? AND tenant_id = ?',
            [$tenantType, $tenantId]
        );
    }
}
