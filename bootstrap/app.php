<?php

declare(strict_types=1);

use Dotenv\Dotenv;

$basePath = dirname(__DIR__);

if (file_exists($basePath . '/vendor/autoload.php')) {
    require $basePath . '/vendor/autoload.php';
}

if (class_exists(Dotenv::class) && file_exists($basePath . '/.env')) {
    Dotenv::createImmutable($basePath)->safeLoad();
}

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }
}

$config = require $basePath . '/config/app.php';

return [
    'base_path' => $basePath,
    'config' => $config,
];
