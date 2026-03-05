<?php

declare(strict_types=1);

$app = require dirname(__DIR__) . '/bootstrap/app.php';

$routes = array_merge(
    require dirname(__DIR__) . '/routes/web.php',
    require dirname(__DIR__) . '/routes/api.php'
);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

foreach ($routes as [$routeMethod, $routePath, $handler]) {
    if ($method === $routeMethod && $uri === $routePath) {
        $response = $handler($app);

        if (str_starts_with((string) $routePath, '/api') || $routePath === '/health') {
            header('Content-Type: application/json');
        }

        echo $response;
        exit;
    }
}

http_response_code(404);
header('Content-Type: application/json');
echo json_encode(['error' => 'Not Found']);
