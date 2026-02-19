<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateMktMerchandiseOptionValuesTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('mkt_merchandise_option_values', [
            'id' => false,
            'primary_key' => 'id',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false])
            ->addColumn('option_id', 'integer', ['signed' => false])
            ->addColumn('name', 'string', ['limit' => 255])
            ->addColumn('sales', 'integer', ['default' => 0])

            // Indexes
            ->addIndex(['option_id'])

            ->create();
    }
}
