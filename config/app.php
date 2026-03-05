<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => env('APP_NAME', 'PDF Platform'),
        'env' => env('APP_ENV', 'production'),
        'debug' => filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOL),
        'url' => env('APP_URL', 'http://localhost'),
        'key' => env('APP_KEY', ''),
    ],
    'database' => [
        'driver' => 'mysql',
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '3306'),
        'name' => env('DB_DATABASE', ''),
        'user' => env('DB_USERNAME', ''),
        'password' => env('DB_PASSWORD', ''),
        'charset' => env('DB_CHARSET', 'utf8mb4'),
        'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
    ],
    'payments' => [
        'stripe' => [
            'public_key' => env('STRIPE_PUBLIC_KEY', ''),
            'secret_key' => env('STRIPE_SECRET_KEY', ''),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET', ''),
        ],
        'razorpay' => [
            'key_id' => env('RAZORPAY_KEY_ID', ''),
            'key_secret' => env('RAZORPAY_KEY_SECRET', ''),
            'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),
        ],
    ],
    'mail' => [
        'mailer' => env('MAIL_MAILER', 'smtp'),
        'host' => env('MAIL_HOST', ''),
        'port' => env('MAIL_PORT', '587'),
        'username' => env('MAIL_USERNAME', ''),
        'password' => env('MAIL_PASSWORD', ''),
        'encryption' => env('MAIL_ENCRYPTION', 'tls'),
        'from_address' => env('MAIL_FROM_ADDRESS', 'noreply@example.com'),
        'from_name' => env('MAIL_FROM_NAME', env('APP_NAME', 'PDF Platform')),
    ],
    'storage' => [
        'driver' => env('STORAGE_DRIVER', 'local'),
        'local_path' => env('STORAGE_LOCAL_PATH', dirname(__DIR__) . '/storage'),
        's3_bucket' => env('STORAGE_S3_BUCKET', ''),
        's3_region' => env('STORAGE_S3_REGION', ''),
        's3_key' => env('STORAGE_S3_KEY', ''),
        's3_secret' => env('STORAGE_S3_SECRET', ''),
    ],
];
