<?php

declare(strict_types=1);

namespace Marktic\Product\Utility;

use ByTIC\PackageBase\Utility\ModelFinder;
use Marktic\Product\Merchandises\Models\Merchandises;
use Marktic\Product\MerchandiseOptions\Models\MerchandiseOptions;
use Marktic\Product\MerchandiseOptionValues\Models\MerchandiseOptionValues;
use Marktic\Product\MerchandiseVariations\Models\MerchandiseVariations;
use Marktic\Product\ProductServiceProvider;
use Marktic\Product\StockRecords\Models\StockRecords;
use Nip\Records\RecordManager;

/**
 * Class ProductModels
 * @package Marktic\Product\Utility
 */
class ProductModels extends ModelFinder
{
    public const MERCHANDISES = 'merchandises';
    public const MERCHANDISE_OPTIONS = 'merchandiseOptions';
    public const MERCHANDISE_OPTION_VALUES = 'merchandiseOptionValues';
    public const MERCHANDISE_VARIATIONS = 'merchandiseVariations';
    public const STOCK_RECORDS = 'stockRecords';

    public static function merchandises(): Merchandises|RecordManager
    {
        return static::getModels(self::MERCHANDISES, Merchandises::class);
    }

    public static function merchandisesClass(): string
    {
        return static::getModelsClass(self::MERCHANDISES, Merchandises::class);
    }

    public static function merchandiseOptions(): MerchandiseOptions|RecordManager
    {
        return static::getModels(self::MERCHANDISE_OPTIONS, MerchandiseOptions::class);
    }

    public static function merchandiseOptionsClass(): string
    {
        return static::getModelsClass(self::MERCHANDISE_OPTIONS, MerchandiseOptions::class);
    }

    public static function merchandiseOptionValues(): MerchandiseOptionValues|RecordManager
    {
        return static::getModels(self::MERCHANDISE_OPTION_VALUES, MerchandiseOptionValues::class);
    }

    public static function merchandiseOptionValuesClass(): string
    {
        return static::getModelsClass(self::MERCHANDISE_OPTION_VALUES, MerchandiseOptionValues::class);
    }

    public static function merchandiseVariations(): MerchandiseVariations|RecordManager
    {
        return static::getModels(self::MERCHANDISE_VARIATIONS, MerchandiseVariations::class);
    }

    public static function merchandiseVariationsClass(): string
    {
        return static::getModelsClass(self::MERCHANDISE_VARIATIONS, MerchandiseVariations::class);
    }

    public static function stockRecords(): StockRecords|RecordManager
    {
        return static::getModels(self::STOCK_RECORDS, StockRecords::class);
    }

    public static function stockRecordsClass(): string
    {
        return static::getModelsClass(self::STOCK_RECORDS, StockRecords::class);
    }

    protected static function packageName(): string
    {
        return ProductServiceProvider::NAME;
    }
}
