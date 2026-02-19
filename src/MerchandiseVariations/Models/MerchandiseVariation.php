<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseVariations\Models;

use Marktic\Product\AbstractBase\Models\ProductRecord;

/**
 * Class MerchandiseVariation
 * @package Marktic\Product\MerchandiseVariations\Models
 *
 * @property int $id
 * @property int $merchandise_id
 * @property string $combination_hash
 * @property float|null $price
 * @property string|null $metadata
 * @property string $created
 * @property string $modified
 */
class MerchandiseVariation extends ProductRecord
{
    use MerchandiseVariationTrait;
}
