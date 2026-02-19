<?php

declare(strict_types=1);

use Marktic\Product\MerchandiseVariations\Models\MerchandiseVariation;

/**
 * Class MerchandiseVariationHashTest
 */
class MerchandiseVariationHashTest extends \PHPUnit\Framework\TestCase
{
    public function testGenerateCombinationHashIsConsistent(): void
    {
        $hash1 = MerchandiseVariation::generateCombinationHash([1, 2, 3]);
        $hash2 = MerchandiseVariation::generateCombinationHash([1, 2, 3]);

        $this->assertSame($hash1, $hash2);
    }

    public function testGenerateCombinationHashIsSortOrderIndependent(): void
    {
        $hash1 = MerchandiseVariation::generateCombinationHash([3, 1, 2]);
        $hash2 = MerchandiseVariation::generateCombinationHash([1, 2, 3]);

        $this->assertSame($hash1, $hash2);
    }

    public function testGenerateCombinationHashDiffersForDifferentValues(): void
    {
        $hash1 = MerchandiseVariation::generateCombinationHash([1, 2]);
        $hash2 = MerchandiseVariation::generateCombinationHash([1, 3]);

        $this->assertNotSame($hash1, $hash2);
    }

    public function testGenerateCombinationHashProducesSha1Length(): void
    {
        $hash = MerchandiseVariation::generateCombinationHash([1, 2, 3]);

        $this->assertSame(40, strlen($hash));
    }
}
