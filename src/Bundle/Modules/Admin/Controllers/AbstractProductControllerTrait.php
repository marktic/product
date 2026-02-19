<?php

declare(strict_types=1);

namespace Marktic\Product\Bundle\Modules\Admin\Controllers;

use Marktic\Product\Utility\ProductModels;

/**
 * Trait AbstractProductControllerTrait
 * @package Marktic\Product\Bundle\Modules\Admin\Controllers
 */
trait AbstractProductControllerTrait
{
    protected function generateModelName(): string
    {
        return ProductModels::merchandisesClass();
    }
}
