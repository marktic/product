<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseOptionValues\Models;

/**
 * Trait MerchandiseOptionValueRepositoryTrait
 * @package Marktic\Product\MerchandiseOptionValues\Models
 */
trait MerchandiseOptionValueRepositoryTrait
{
    public function findByOption(int $optionId): array
    {
        return $this->findByWhere('option_id = ?', [$optionId]);
    }
}
