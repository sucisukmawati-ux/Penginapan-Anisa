<?php

namespace App\Services;

use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class RevenueReportService
{
    /**
     * @return Collection<int, array{period: string, payment_count: int, total: float}>
     */
    public function summarize(CarbonImmutable $from, CarbonImmutable $to, string $grouping): Collection
    {
        $periodFormat = $grouping === 'day' ? 'Y-m-d' : 'Y-m';

        return Payment::query()
            ->where('status', 'paid')
            ->whereBetween('updated_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderBy('updated_at')
            ->get(['amount', 'updated_at'])
            ->groupBy(static fn (Payment $payment): string => $payment->updated_at->format($periodFormat))
            ->map(static fn (Collection $payments, string $period): array => [
                'period' => $period,
                'payment_count' => $payments->count(),
                'total' => (float) $payments->sum(
                    static fn (Payment $payment): float => (float) $payment->amount,
                ),
            ])
            ->sortKeys()
            ->values();
    }
}
