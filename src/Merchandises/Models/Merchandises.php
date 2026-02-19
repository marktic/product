<?php

declare(strict_types=1);

namespace Marktic\Product\Merchandises\Models;

use Marktic\Product\AbstractBase\Models\ProductRecordManager;
use Marktic\Product\Utility\PackageConfig;
use Marktic\Product\Utility\ProductModels;

/**
 * Class Merchandises
 * @package Marktic\Product\Merchandises\Models
 *
 * @method Merchandise getNew($data = [])
 * @method Merchandise findOne($id)
 * @method Merchandise[] findAll()
 */
class Merchandises extends ProductRecordManager
{
    use MerchandiseRepositoryTrait;

    public const TABLE = 'mkt_merchandises';
    public const CONTROLLER = 'mkt_product-merchandises';

    public function initRelations(): void
    {
        parent::initRelations();
        $this->initRelationsProduct();
    }

    protected function generateTable(): string
    {
        return PackageConfig::tableName(ProductModels::MERCHANDISES, self::TABLE);
    }

    protected function generateController(): string
    {
        return self::CONTROLLER;
    }
}
