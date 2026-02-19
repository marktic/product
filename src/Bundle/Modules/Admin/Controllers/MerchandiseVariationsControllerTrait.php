<?php

declare(strict_types=1);

namespace Marktic\Product\Bundle\Modules\Admin\Controllers;

use Marktic\Product\MerchandiseVariations\Actions\Generate\GenerateVariationsForMerchandise;
use Marktic\Product\Utility\ProductModels;

/**
 * Trait MerchandiseVariationsControllerTrait
 * @package Marktic\Product\Bundle\Modules\Admin\Controllers
 */
trait MerchandiseVariationsControllerTrait
{
    use AbstractProductControllerTrait;

    protected function generateModelName(): string
    {
        return ProductModels::merchandiseVariationsClass();
    }

    public function generate(): void
    {
        $merchandise = ProductModels::merchandises()->findOne($this->getRequest()->get('merchandise_id'));

        $action = new GenerateVariationsForMerchandise();
        $action->setMerchandise($merchandise);
        $action->execute();

        $this->redirect(
            $this->getRequest()->getUri()->getPath()
        );
    }
}
