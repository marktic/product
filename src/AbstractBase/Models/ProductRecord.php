<?php

declare(strict_types=1);

namespace Marktic\Product\AbstractBase\Models;

use ByTIC\DataObjects\Behaviors\Timestampable\TimestampableTrait;
use ByTIC\Records\Behaviors\HasForms\HasFormsRecordTrait;
use Nip\Records\Record;

/**
 * Class ProductRecord
 * @package Marktic\Product\AbstractBase\Models
 */
abstract class ProductRecord extends Record
{
    use TimestampableTrait;
    use HasFormsRecordTrait;

    /**
     * @var string
     */
    protected static $createTimestamps = ['created'];

    /**
     * @var string
     */
    protected static $updateTimestamps = ['modified'];
}
