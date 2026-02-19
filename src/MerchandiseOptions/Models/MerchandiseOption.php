<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseOptions\Models;

use Marktic\Product\AbstractBase\Models\ProductRecord;

/**
 * Class MerchandiseOption
 * @package Marktic\Product\MerchandiseOptions\Models
 *
 * @property int $id
 * @property int $merchandise_id
 * @property string $name
 * @property int $sales
 */
class MerchandiseOption extends ProductRecord
{
    use MerchandiseOptionTrait;
}
