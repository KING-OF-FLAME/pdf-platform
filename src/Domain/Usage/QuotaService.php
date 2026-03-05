<?php

declare(strict_types=1);

namespace App\Domain\Usage;

final class QuotaService
{
    /**
     * @param array<string, int|string> $plan
     * @param array<string, int> $usage
     */
    public function canConsume(string $metric, int $requested, array $plan, array $usage, int $credits): array
    {
        $metricMap = [
            'jobs' => ['daily' => 'jobs_per_day', 'monthly' => 'jobs_per_month', 'credit_rate' => 1],
            'ocr_pages' => ['daily' => 'ocr_pages_per_day', 'monthly' => 'ocr_pages_per_month', 'credit_rate' => 10],
            'api_requests' => ['daily' => 'api_requests_per_day', 'monthly' => 'api_requests_per_day', 'credit_rate' => 50],
        ];

        if (!isset($metricMap[$metric])) {
            return ['allowed' => false, 'reason' => 'unknown_metric'];
        }

        $limits = $metricMap[$metric];
        $dailyLimit = (int) $plan[$limits['daily']];
        $monthlyLimit = (int) $plan[$limits['monthly']];

        $dailyUsed = $usage[$metric . '_daily'] ?? 0;
        $monthlyUsed = $usage[$metric . '_monthly'] ?? 0;

        $withinPlan = ($dailyUsed + $requested <= $dailyLimit) && ($monthlyUsed + $requested <= $monthlyLimit);
        if ($withinPlan) {
            return ['allowed' => true, 'credits_spent' => 0, 'mode' => 'in_plan'];
        }

        if (($plan['overage_mode'] ?? 'hard_stop') !== 'soft_with_credits') {
            return ['allowed' => false, 'reason' => 'plan_limit_reached'];
        }

        $creditRate = (int) $limits['credit_rate'];
        $creditsRequired = (int) ceil($requested / $creditRate);

        if ($credits < $creditsRequired) {
            return ['allowed' => false, 'reason' => 'insufficient_credits'];
        }

        return ['allowed' => true, 'credits_spent' => $creditsRequired, 'mode' => 'overage_credits'];
    }
}
