<?php

declare(strict_types=1);

namespace Marktic\Product\AbstractBase\Models;

use ByTIC\DataObjects\Behaviors\Timestampable\TimestampableManagerTrait;
use ByTIC\Records\Behaviors\HasForms\HasFormsRecordsTrait;
use Nip\I18n\Translatable\HasTranslations;
use Nip\Records\RecordManager;

/**
 * Class ProductRecordManager
 * @package Marktic\Product\AbstractBase\Models
 */
abstract class ProductRecordManager extends RecordManager
{
    use TimestampableManagerTrait;
    use HasTranslations;
    use HasFormsRecordsTrait;
    use HasDatabaseConnectionTrait;

    /**
     * @return string
     */
    public function getTranslateRoot(): string
    {
        return $this->getController();
    }
}
