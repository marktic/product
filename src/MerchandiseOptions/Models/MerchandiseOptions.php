<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseOptions\Models;

use Marktic\Product\AbstractBase\Models\ProductRecordManager;
use Marktic\Product\Utility\PackageConfig;
use Marktic\Product\Utility\ProductModels;

/**
 * Class MerchandiseOptions
 * @package Marktic\Product\MerchandiseOptions\Models
 *
 * @method MerchandiseOption getNew($data = [])
 * @method MerchandiseOption findOne($id)
 * @method MerchandiseOption[] findAll()
 */
class MerchandiseOptions extends ProductRecordManager
{
    use MerchandiseOptionRepositoryTrait;

    public const TABLE = 'mkt_merchandise_options';
    public const CONTROLLER = 'mkt_product-merchandise_options';

    public function initRelations(): void
    {
        parent::initRelations();
        $this->initRelationsProductOptions();
    }

    protected function generateTable(): string
    {
        return PackageConfig::tableName(ProductModels::MERCHANDISE_OPTIONS, self::TABLE);
    }

    protected function generateController(): string
    {
        return self::CONTROLLER;
    }
}
