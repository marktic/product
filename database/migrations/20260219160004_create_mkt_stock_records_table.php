<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateMktStockRecordsTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('mkt_stock_records', [
            'id' => false,
            'primary_key' => 'id',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false])

            // Polymorphic parent: 'merchandise' | 'variation'
            ->addColumn('parent_type', 'string', ['limit' => 50])
            ->addColumn('parent_id', 'integer', ['signed' => false])

            ->addColumn('stock', 'integer', ['default' => 0])
            ->addColumn('sales', 'integer', ['default' => 0])

            // Timestamps
            ->addTimestamps('created', 'modified')

            // Indexes
            ->addIndex(['parent_type', 'parent_id'], ['unique' => true, 'name' => 'stock_unique_per_parent'])

            ->create();
    }
}
