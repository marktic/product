<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateMktMerchandiseVariationsTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('mkt_merchandise_variations', [
            'id' => false,
            'primary_key' => 'id',
        ]);

        $table->addColumn('id', 'integer', ['identity' => true, 'signed' => false])
            ->addColumn('merchandise_id', 'integer', ['signed' => false])

            // Deterministic hash of sorted option_value_ids (sha1)
            ->addColumn('combination_hash', 'string', ['limit' => 64])

            ->addColumn('price', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => true])
            ->addColumn('metadata', 'json', ['null' => true])

            // Timestamps
            ->addTimestamps('created', 'modified')

            // Indexes
            ->addIndex(['merchandise_id'])
            ->addIndex(['combination_hash'], ['unique' => true, 'name' => 'variation_unique_combination_hash'])

            ->create();
    }
}
