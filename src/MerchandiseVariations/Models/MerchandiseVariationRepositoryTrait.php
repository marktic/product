<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseVariations\Models;

/**
 * Trait MerchandiseVariationRepositoryTrait
 * @package Marktic\Product\MerchandiseVariations\Models
 */
trait MerchandiseVariationRepositoryTrait
{
    public function findByMerchandise(int $merchandiseId): array
    {
        return $this->findByWhere('merchandise_id = ?', [$merchandiseId]);
    }

    public function findByCombinationHash(string $hash): ?MerchandiseVariation
    {
        return $this->findOneByField('combination_hash', $hash);
    }

    public function existsByCombinationHash(string $hash): bool
    {
        return null !== $this->findByCombinationHash($hash);
    }
}
