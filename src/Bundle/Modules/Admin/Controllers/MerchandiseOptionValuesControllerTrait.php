<?php

declare(strict_types=1);

namespace Marktic\Product\Bundle\Modules\Admin\Controllers;

use Marktic\Product\Utility\ProductModels;

/**
 * Trait MerchandiseOptionValuesControllerTrait
 * @package Marktic\Product\Bundle\Modules\Admin\Controllers
 */
trait MerchandiseOptionValuesControllerTrait
{
    use AbstractProductControllerTrait;

    protected function generateModelName(): string
    {
        return ProductModels::merchandiseOptionValuesClass();
    }
}
