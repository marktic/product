<?php

declare(strict_types=1);

namespace Marktic\Product\Bundle\Modules\Admin\Controllers;

use Marktic\Product\Utility\ProductModels;

/**
 * Trait StockRecordsControllerTrait
 * @package Marktic\Product\Bundle\Modules\Admin\Controllers
 */
trait StockRecordsControllerTrait
{
    use AbstractProductControllerTrait;

    protected function generateModelName(): string
    {
        return ProductModels::stockRecordsClass();
    }
}
