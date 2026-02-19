<?php

declare(strict_types=1);

namespace Marktic\Product\Merchandises\Actions;

use Bytic\Actions\Action;
use Bytic\Actions\Behaviours\Entities\HasRepository;
use Marktic\Product\Merchandises\Models\Merchandises;
use Marktic\Product\Utility\ProductModels;
use Nip\Records\AbstractModels\RecordManager;

/**
 * @method Merchandises getRepository
 */
abstract class AbstractAction extends Action
{
    use HasRepository;

    protected function generateRepository(): RecordManager
    {
        return ProductModels::merchandises();
    }
}
