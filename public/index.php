<?php

declare(strict_types=1);

use App\Core\Router;
use App\Domain\Plans\PlanCatalog;
use App\Support\Response;

require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Support/Response.php';
require_once __DIR__ . '/../src/Domain/Plans/PlanCatalog.php';

$router = new Router();

$router->get('/health', static function (): void {
    Response::json(['status' => 'ok', 'service' => 'pdf-platform']);
});

$router->get('/api/v1/meta/plans', static function (): void {
    Response::json([
        'data' => PlanCatalog::all(),
        'meta' => ['version' => 'v1'],
    ]);
});

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
