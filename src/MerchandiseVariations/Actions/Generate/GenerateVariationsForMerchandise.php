<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseVariations\Actions\Generate;

use Marktic\Product\Merchandises\Models\Merchandise;
use Marktic\Product\MerchandiseOptions\Models\MerchandiseOption;
use Marktic\Product\MerchandiseVariations\Actions\AbstractAction;
use Marktic\Product\MerchandiseVariations\Models\MerchandiseVariation;
use Marktic\Product\Utility\ProductModels;

/**
 * Class GenerateVariationsForMerchandise
 *
 * Generates all cartesian product combinations of option values for a merchandise item.
 * Skips existing combinations (avoids regenerating).
 *
 * @package Marktic\Product\MerchandiseVariations\Actions\Generate
 */
class GenerateVariationsForMerchandise extends AbstractAction
{
    private Merchandise $merchandise;

    /** @var MerchandiseVariation[] */
    private array $created = [];

    public function setMerchandise(Merchandise $merchandise): self
    {
        $this->merchandise = $merchandise;
        return $this;
    }

    public function getMerchandise(): Merchandise
    {
        return $this->merchandise;
    }

    /**
     * @return MerchandiseVariation[]
     */
    public function getCreated(): array
    {
        return $this->created;
    }

    public function execute(): void
    {
        $this->created = [];

        $options = ProductModels::merchandiseOptions()->findByMerchandise($this->merchandise->id);

        if (empty($options)) {
            return;
        }

        /** @var int[][] $optionValueGroups */
        $optionValueGroups = [];
        foreach ($options as $option) {
            /** @var MerchandiseOption $option */
            $values = ProductModels::merchandiseOptionValues()->findByOption($option->id);
            $ids = array_map(fn($v) => (int) $v->id, $values);
            if (!empty($ids)) {
                $optionValueGroups[] = $ids;
            }
        }

        if (empty($optionValueGroups)) {
            return;
        }

        $combinations = $this->cartesianProduct($optionValueGroups);
        $variations = $this->getRepository();

        foreach ($combinations as $combination) {
            $hash = MerchandiseVariation::generateCombinationHash($combination);

            if ($variations->existsByCombinationHash($hash)) {
                continue;
            }

            /** @var MerchandiseVariation $variation */
            $variation = $variations->getNew([
                'merchandise_id' => $this->merchandise->id,
                'combination_hash' => $hash,
            ]);
            $variation->insert();

            $this->created[] = $variation;
        }
    }

    /**
     * Compute cartesian product of multiple arrays.
     *
     * @param int[][] $sets
     * @return int[][]
     */
    private function cartesianProduct(array $sets): array
    {
        $result = [[]];

        foreach ($sets as $set) {
            $append = [];
            foreach ($result as $product) {
                foreach ($set as $item) {
                    $append[] = array_merge($product, [$item]);
                }
            }
            $result = $append;
        }

        return $result;
    }
}
