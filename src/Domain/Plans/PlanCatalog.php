<?php

declare(strict_types=1);

namespace App\Domain\Plans;

final class PlanCatalog
{
    /**
     * @return array<string, array<string, int|string>>
     */
    public static function all(): array
    {
        return [
            'free' => [
                'price_usd' => 0,
                'max_file_mb' => 25,
                'max_pages_per_pdf' => 200,
                'jobs_per_day' => 20,
                'jobs_per_month' => 300,
                'ocr_pages_per_day' => 20,
                'ocr_pages_per_month' => 300,
                'api_requests_per_minute' => 10,
                'api_requests_per_day' => 500,
                'concurrent_jobs' => 1,
                'overage_mode' => 'hard_stop',
            ],
            'starter' => [
                'price_usd' => 9,
                'max_file_mb' => 100,
                'max_pages_per_pdf' => 500,
                'jobs_per_day' => 200,
                'jobs_per_month' => 4000,
                'ocr_pages_per_day' => 200,
                'ocr_pages_per_month' => 4000,
                'api_requests_per_minute' => 60,
                'api_requests_per_day' => 10000,
                'concurrent_jobs' => 2,
                'overage_mode' => 'soft_with_credits',
            ],
            'pro' => [
                'price_usd' => 29,
                'max_file_mb' => 300,
                'max_pages_per_pdf' => 1500,
                'jobs_per_day' => 1000,
                'jobs_per_month' => 25000,
                'ocr_pages_per_day' => 1000,
                'ocr_pages_per_month' => 25000,
                'api_requests_per_minute' => 180,
                'api_requests_per_day' => 75000,
                'concurrent_jobs' => 5,
                'overage_mode' => 'soft_with_credits',
            ],
            'business' => [
                'price_usd' => 99,
                'max_file_mb' => 1024,
                'max_pages_per_pdf' => 5000,
                'jobs_per_day' => 5000,
                'jobs_per_month' => 150000,
                'ocr_pages_per_day' => 5000,
                'ocr_pages_per_month' => 150000,
                'api_requests_per_minute' => 600,
                'api_requests_per_day' => 500000,
                'concurrent_jobs' => 15,
                'overage_mode' => 'soft_with_credits',
            ],
        ];
    }
}
