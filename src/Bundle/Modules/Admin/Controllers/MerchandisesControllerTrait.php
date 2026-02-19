<?php

declare(strict_types=1);

namespace Marktic\Product\Bundle\Modules\Admin\Controllers;

use Marktic\Product\Utility\ProductModels;

/**
 * Trait MerchandisesControllerTrait
 * @package Marktic\Product\Bundle\Modules\Admin\Controllers
 */
trait MerchandisesControllerTrait
{
    use AbstractProductControllerTrait;

    protected function generateModelName(): string
    {
        return ProductModels::merchandisesClass();
    }
}
