<?php

declare(strict_types=1);

namespace Marktic\Product\Bundle\Modules\Admin\Controllers;

use Marktic\Product\Utility\ProductModels;

/**
 * Trait MerchandiseOptionsControllerTrait
 * @package Marktic\Product\Bundle\Modules\Admin\Controllers
 */
trait MerchandiseOptionsControllerTrait
{
    use AbstractProductControllerTrait;

    protected function generateModelName(): string
    {
        return ProductModels::merchandiseOptionsClass();
    }
}
