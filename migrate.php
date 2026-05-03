<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Database.php';

$config = require __DIR__ . '/config.php';
$database = new Database($config['db']);
$database->applyMigrations(__DIR__ . '/migrations');

echo "Migrations applied.\n";
