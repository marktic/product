<?php

declare(strict_types=1);

$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    echo 'Please run "composer install" before running tests.' . PHP_EOL;
    exit(1);
}

require_once $autoloadPath;
