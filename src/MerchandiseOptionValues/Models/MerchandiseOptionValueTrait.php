<?php

declare(strict_types=1);

namespace Marktic\Product\MerchandiseOptionValues\Models;

/**
 * Trait MerchandiseOptionValueTrait
 * @package Marktic\Product\MerchandiseOptionValues\Models
 */
trait MerchandiseOptionValueTrait
{
    protected int $option_id = 0;
    protected string $name = '';
    protected int $sales = 0;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getOptionId(): int
    {
        return $this->option_id;
    }

    public function setOptionId(int $optionId): self
    {
        $this->option_id = $optionId;
        return $this;
    }

    public function getSales(): int
    {
        return $this->sales;
    }
}
