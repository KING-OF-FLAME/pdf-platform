<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => 'PDF Platform',
        'env' => 'production',
        'debug' => false,
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'pdf_platform',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'queue' => [
        'global_concurrency' => 20,
        'lock_ttl_seconds' => 180,
    ],
];
