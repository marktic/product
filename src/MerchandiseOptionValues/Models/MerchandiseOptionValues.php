<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseOptionValues\Models;

use Marktic\Product\AbstractBase\Models\ProductRecordManager;
use Marktic\Product\Utility\PackageConfig;
use Marktic\Product\Utility\ProductModels;

/**
 * Class MerchandiseOptionValues
 * @package Marktic\Product\MerchandiseOptionValues\Models
 *
 * @method MerchandiseOptionValue getNew($data = [])
 * @method MerchandiseOptionValue findOne($id)
 * @method MerchandiseOptionValue[] findAll()
 */
class MerchandiseOptionValues extends ProductRecordManager
{
    use MerchandiseOptionValueRepositoryTrait;

    public const TABLE = 'mkt_merchandise_option_values';
    public const CONTROLLER = 'mkt_product-merchandise_option_values';

    public function initRelations(): void
    {
        parent::initRelations();
    }

    protected function generateTable(): string
    {
        return PackageConfig::tableName(ProductModels::MERCHANDISE_OPTION_VALUES, self::TABLE);
    }

    protected function generateController(): string
    {
        return self::CONTROLLER;
    }
}
