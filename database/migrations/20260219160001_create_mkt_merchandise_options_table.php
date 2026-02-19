<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateMktMerchandiseOptionsTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('mkt_merchandise_options', [
            'id' => false,
            'primary_key' => 'id',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false])
            ->addColumn('merchandise_id', 'integer', ['signed' => false])
            ->addColumn('name', 'string', ['limit' => 255])
            ->addColumn('sales', 'integer', ['default' => 0])

            // Indexes
            ->addIndex(['merchandise_id'])

            ->create();
    }
}
