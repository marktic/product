<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseVariations\Models;

use Marktic\Product\AbstractBase\Models\ProductRecordManager;
use Marktic\Product\Utility\PackageConfig;
use Marktic\Product\Utility\ProductModels;

/**
 * Class MerchandiseVariations
 * @package Marktic\Product\MerchandiseVariations\Models
 *
 * @method MerchandiseVariation getNew($data = [])
 * @method MerchandiseVariation findOne($id)
 * @method MerchandiseVariation[] findAll()
 */
class MerchandiseVariations extends ProductRecordManager
{
    use MerchandiseVariationRepositoryTrait;

    public const TABLE = 'mkt_merchandise_variations';
    public const CONTROLLER = 'mkt_product-merchandise_variations';

    public function initRelations(): void
    {
        parent::initRelations();
    }

    protected function generateTable(): string
    {
        return PackageConfig::tableName(ProductModels::MERCHANDISE_VARIATIONS, self::TABLE);
    }

    protected function generateController(): string
    {
        return self::CONTROLLER;
    }
}
