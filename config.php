<?php
declare(strict_types=1);
return [
    'host' => getenv('INV_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('INV_DB_PORT') ?: '3306',
    'database' => getenv('INV_DB_NAME') ?: 'inventory_management',
    'username' => getenv('INV_DB_USER') ?: 'root',
    'password' => getenv('INV_DB_PASS') ?: '',
];
