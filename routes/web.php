<?php

declare(strict_types=1);

return [
    ['GET', '/', static fn () => 'PDF Platform is running.'],
    ['GET', '/health', static fn () => json_encode(['status' => 'ok'])],
];
