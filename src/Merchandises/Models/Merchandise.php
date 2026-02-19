<?php

declare(strict_types=1);

namespace Marktic\Product\Merchandises\Models;

use Marktic\Product\AbstractBase\Models\ProductRecord;

/**
 * Class Merchandise
 * @package Marktic\Product\Merchandises\Models
 *
 * @property int $id
 * @property string $tenant_type
 * @property int $tenant_id
 * @property string $name
 * @property string|null $description
 * @property string|null $date_start
 * @property string|null $date_end
 * @property int $quantity
 * @property int $cart_quantity_max
 * @property int $sales
 * @property string|null $options
 * @property string|null $metadata
 * @property int|null $sort_order
 * @property string $created
 * @property string $modified
 */
class Merchandise extends ProductRecord
{
    use MerchandiseTrait;
}
