<?php

use Marktic\Product\Merchandises\Models\Merchandises;
use Marktic\Product\MerchandiseOptions\Models\MerchandiseOptions;
use Marktic\Product\MerchandiseOptionValues\Models\MerchandiseOptionValues;
use Marktic\Product\MerchandiseVariations\Models\MerchandiseVariations;
use Marktic\Product\StockRecords\Models\StockRecords;
use Marktic\Product\Utility\ProductModels;

return [
    'models' => [
        ProductModels::MERCHANDISES => Merchandises::class,
        ProductModels::MERCHANDISE_OPTIONS => MerchandiseOptions::class,
        ProductModels::MERCHANDISE_OPTION_VALUES => MerchandiseOptionValues::class,
        ProductModels::MERCHANDISE_VARIATIONS => MerchandiseVariations::class,
        ProductModels::STOCK_RECORDS => StockRecords::class,
    ],
    'tables' => [
        ProductModels::MERCHANDISES => Merchandises::TABLE,
        ProductModels::MERCHANDISE_OPTIONS => MerchandiseOptions::TABLE,
        ProductModels::MERCHANDISE_OPTION_VALUES => MerchandiseOptionValues::TABLE,
        ProductModels::MERCHANDISE_VARIATIONS => MerchandiseVariations::TABLE,
        ProductModels::STOCK_RECORDS => StockRecords::TABLE,
    ],
    'database' => [
        'connection' => 'main',
        'migrations' => true,
    ],
];
