<?php

declare(strict_types=1);

return [
    ['GET', '/api/ping', static fn () => json_encode(['message' => 'pong'])],
];
