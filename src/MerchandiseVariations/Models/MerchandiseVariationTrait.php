<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseVariations\Models;

/**
 * Trait MerchandiseVariationTrait
 * @package Marktic\Product\MerchandiseVariations\Models
 */
trait MerchandiseVariationTrait
{
    protected int $merchandise_id = 0;
    protected string $combination_hash = '';
    protected ?float $price = null;
    protected ?string $metadata = null;

    public function getMerchandiseId(): int
    {
        return $this->merchandise_id;
    }

    public function setMerchandiseId(int $merchandiseId): self
    {
        $this->merchandise_id = $merchandiseId;
        return $this;
    }

    public function getCombinationHash(): string
    {
        return $this->combination_hash;
    }

    public function setCombinationHash(string $combinationHash): self
    {
        $this->combination_hash = $combinationHash;
        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): self
    {
        $this->price = $price;
        return $this;
    }

    public function getMetadata(): ?array
    {
        if (empty($this->metadata)) {
            return null;
        }
        return json_decode($this->metadata, true);
    }

    public function setMetadata(array $metadata): self
    {
        $this->metadata = json_encode($metadata);
        return $this;
    }

    /**
     * Generate deterministic combination hash from sorted option value IDs.
     *
     * @param int[] $optionValueIds
     */
    public static function generateCombinationHash(array $optionValueIds): string
    {
        sort($optionValueIds);
        return sha1(implode('-', $optionValueIds));
    }
}
