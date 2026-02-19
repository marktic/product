<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseOptionValues\Actions;

use Bytic\Actions\Action;
use Bytic\Actions\Behaviours\Entities\HasRepository;
use Marktic\Product\MerchandiseOptionValues\Models\MerchandiseOptionValues;
use Marktic\Product\Utility\ProductModels;
use Nip\Records\AbstractModels\RecordManager;

/**
 * @method MerchandiseOptionValues getRepository
 */
abstract class AbstractAction extends Action
{
    use HasRepository;

    protected function generateRepository(): RecordManager
    {
        return ProductModels::merchandiseOptionValues();
    }
}
