<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseVariations\Actions;

use Bytic\Actions\Action;
use Bytic\Actions\Behaviours\Entities\HasRepository;
use Marktic\Product\MerchandiseVariations\Models\MerchandiseVariations;
use Marktic\Product\Utility\ProductModels;
use Nip\Records\AbstractModels\RecordManager;

/**
 * @method MerchandiseVariations getRepository
 */
abstract class AbstractAction extends Action
{
    use HasRepository;

    protected function generateRepository(): RecordManager
    {
        return ProductModels::merchandiseVariations();
    }
}
