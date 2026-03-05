<?php

declare(strict_types=1);

namespace App\Core;

use App\Support\Response;

final class Router
{
    /** @var array<string, callable> */
    private array $getRoutes = [];

    public function get(string $path, callable $handler): void
    {
        $this->getRoutes[$path] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        if ($method !== 'GET') {
            Response::json(['error' => ['code' => 'method_not_allowed', 'message' => 'Only GET routes are available in bootstrap']], 405);
            return;
        }

        $handler = $this->getRoutes[$path] ?? null;
        if ($handler === null) {
            Response::json(['error' => ['code' => 'not_found', 'message' => 'Route not found']], 404);
            return;
        }

        $handler();
    }
}
