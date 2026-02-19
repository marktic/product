<?php

declare(strict_types=1);

namespace Marktic\Product;

use Bytic\PackageBase\BaseBootableServiceProvider;
use Marktic\Product\Utility\PackageConfig;

/**
 * Class ProductServiceProvider
 * @package Marktic\Product
 */
class ProductServiceProvider extends BaseBootableServiceProvider
{
    public const NAME = 'mkt_product';

    public function migrations(): ?string
    {
        if (PackageConfig::shouldRunMigrations()) {
            return dirname(__DIR__) . '/database/migrations/';
        }

        return null;
    }

    protected function translationsPath(): ?string
    {
        return dirname(__DIR__) . '/resources/lang';
    }
}
