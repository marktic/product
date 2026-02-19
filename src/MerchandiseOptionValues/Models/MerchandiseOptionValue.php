<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseOptionValues\Models;

use Marktic\Product\AbstractBase\Models\ProductRecord;

/**
 * Class MerchandiseOptionValue
 * @package Marktic\Product\MerchandiseOptionValues\Models
 *
 * @property int $id
 * @property int $option_id
 * @property string $name
 * @property int $sales
 */
class MerchandiseOptionValue extends ProductRecord
{
    use MerchandiseOptionValueTrait;
}
