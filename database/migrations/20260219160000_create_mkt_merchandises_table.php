<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateMktMerchandisesTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('mkt_merchandises', [
            'id' => false,
            'primary_key' => 'id',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false])

            // Tenant Context (Polymorphic)
            ->addColumn('tenant_type', 'string', ['limit' => 100])
            ->addColumn('tenant_id', 'integer', ['signed' => false])

            // Core fields
            ->addColumn('name', 'string', ['limit' => 255])
            ->addColumn('description', 'text', ['null' => true])

            // Availability dates
            ->addColumn('date_start', 'date', ['null' => true])
            ->addColumn('date_end', 'date', ['null' => true])

            // Stock & Sales
            ->addColumn('quantity', 'integer', ['default' => 0])
            ->addColumn('cart_quantity_max', 'integer', ['limit' => Phinx\Db\Adapter\MysqlAdapter::INT_TINY, 'default' => 0])
            ->addColumn('sales', 'integer', ['default' => 0])

            // Options & Metadata
            ->addColumn('options', 'text', ['null' => true])
            ->addColumn('metadata', 'json', ['null' => true])

            // Sort
            ->addColumn('sort_order', 'integer', ['limit' => Phinx\Db\Adapter\MysqlAdapter::INT_TINY, 'null' => true])

            // Timestamps
            ->addTimestamps('created', 'modified')

            // Indexes
            ->addIndex(['tenant_type'])
            ->addIndex(['tenant_id'])
            ->addIndex(['name'])

            ->create();
    }
}
