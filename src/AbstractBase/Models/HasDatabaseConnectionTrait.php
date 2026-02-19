<?php

declare(strict_types=1);

namespace Marktic\Product\AbstractBase\Models;

use Marktic\Product\Utility\PackageConfig;
use Nip\Database\Connections\Connection;

/**
 * Trait HasDatabaseConnectionTrait
 * @package Marktic\Product\AbstractBase\Models
 */
trait HasDatabaseConnectionTrait
{
    /**
     * @return Connection
     */
    protected function newDbConnection(): Connection
    {
        return app('db')->connection(PackageConfig::databaseConnection());
    }
}
