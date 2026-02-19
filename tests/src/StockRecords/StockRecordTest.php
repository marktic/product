<?php

declare(strict_types=1);

use Marktic\Product\StockRecords\Exception\InsufficientStockException;
use Marktic\Product\StockRecords\Models\StockRecord;

/**
 * Class StockRecordTest
 */
class StockRecordTest extends \PHPUnit\Framework\TestCase
{
    private function makeStockRecord(int $stock, int $sales): StockRecord
    {
        $record = new StockRecord();
        $record->setStock($stock);
        $record->setSales($sales);
        return $record;
    }

    public function testGetAvailableStock(): void
    {
        $record = $this->makeStockRecord(10, 3);
        $this->assertSame(7, $record->getAvailableStock());
    }

    public function testGetAvailableStockNeverNegative(): void
    {
        $record = $this->makeStockRecord(5, 10);
        $this->assertSame(0, $record->getAvailableStock());
    }

    public function testValidateSufficientThrowsWhenNotEnough(): void
    {
        $this->expectException(InsufficientStockException::class);

        $record = $this->makeStockRecord(5, 3);
        $record->validateSufficient(5);
    }

    public function testValidateSufficientPassesWhenEnough(): void
    {
        $record = $this->makeStockRecord(10, 3);
        $record->validateSufficient(5);
        $this->assertTrue(true);
    }
}
