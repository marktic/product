<?php

declare(strict_types=1);

namespace Marktic\Product\StockRecords\Actions;

use Bytic\Actions\Action;
use Bytic\Actions\Behaviours\Entities\HasRepository;
use Marktic\Product\StockRecords\Models\StockRecords;
use Marktic\Product\Utility\ProductModels;
use Nip\Records\AbstractModels\RecordManager;

/**
 * @method StockRecords getRepository
 */
abstract class AbstractAction extends Action
{
    use HasRepository;

    protected function generateRepository(): RecordManager
    {
        return ProductModels::stockRecords();
    }
}
