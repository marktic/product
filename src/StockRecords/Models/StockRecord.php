<?php

declare(strict_types=1);

namespace Marktic\Product\StockRecords\Models;

use Marktic\Product\AbstractBase\Models\ProductRecord;

/**
 * Class StockRecord
 * @package Marktic\Product\StockRecords\Models
 *
 * @property int $id
 * @property string $parent_type
 * @property int $parent_id
 * @property int $stock
 * @property int $sales
 * @property string $created
 * @property string $modified
 */
class StockRecord extends ProductRecord
{
    use StockRecordTrait;

    public const PARENT_TYPE_MERCHANDISE = 'merchandise';
    public const PARENT_TYPE_VARIATION = 'variation';
}
