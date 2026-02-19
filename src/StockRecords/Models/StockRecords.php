<?php

declare(strict_types=1);

namespace Marktic\Product\StockRecords\Models;

use Marktic\Product\AbstractBase\Models\ProductRecordManager;
use Marktic\Product\Utility\PackageConfig;
use Marktic\Product\Utility\ProductModels;

/**
 * Class StockRecords
 * @package Marktic\Product\StockRecords\Models
 *
 * @method StockRecord getNew($data = [])
 * @method StockRecord findOne($id)
 * @method StockRecord[] findAll()
 */
class StockRecords extends ProductRecordManager
{
    use StockRecordRepositoryTrait;

    public const TABLE = 'mkt_stock_records';
    public const CONTROLLER = 'mkt_product-stock_records';

    public function initRelations(): void
    {
        parent::initRelations();
    }

    protected function generateTable(): string
    {
        return PackageConfig::tableName(ProductModels::STOCK_RECORDS, self::TABLE);
    }

    protected function generateController(): string
    {
        return self::CONTROLLER;
    }
}
