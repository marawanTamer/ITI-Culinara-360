<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ForecastService
{
    public function weeklyChart(?int $branchId = null, string $period = 'week'): array
    {
        $days = match ($period) {
            'month' => 30,
            'year' => 12,
            default => 7,
        };

        $labels = [];
        $actual = [];
        $projected = [];
        $forecast = [];

        if ($period === 'year') {
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $labels[] = $date->format('M');
                $revenue = $this->revenueForRange(
                    $branchId,
                    $date->copy()->startOfMonth(),
                    $date->copy()->endOfMonth()
                );
                $actual[] = round($revenue, 2);
                $projected[] = round($revenue * 0.95, 2);
                $forecast[] = $i <= 1 ? round($revenue * 1.08, 2) : null;
            }
        } else {
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $labels[] = $date->format($days > 7 ? 'M d' : 'D');
                $revenue = $this->revenueForDay($branchId, $date);
                $actual[] = round($revenue, 2);
                $avg = $this->averageDailyRevenue($branchId, 14);
                $projected[] = round($avg, 2);
                $forecast[] = $i === 0 ? round($avg * 1.1, 2) : ($i < 0 ? round($avg * 1.15, 2) : null);
            }

            // Add 2 forecast days ahead
            for ($f = 1; $f <= 2; $f++) {
                $date = Carbon::today()->addDays($f);
                $labels[] = $date->format('D');
                $actual[] = 0;
                $projected[] = 0;
                $avg = $this->averageDailyRevenue($branchId, 14);
                $forecast[] = round($avg * (1 + ($f * 0.05)), 2);
            }
        }

        $maxValue = max(array_merge($actual, array_filter($projected), array_filter($forecast ?: [0]))) ?: 1;

        return compact('labels', 'actual', 'projected', 'forecast', 'maxValue', 'period');
    }

    protected function revenueForDay(?int $branchId, Carbon $date): float
    {
        return $this->revenueForRange($branchId, $date->copy()->startOfDay(), $date->copy()->endOfDay());
    }

    protected function revenueForRange(?int $branchId, Carbon $from, Carbon $to): float
    {
        $query = Order::withoutGlobalScopes()
            ->where('status', 'completed')
            ->whereBetween('created_at', [$from, $to]);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return (float) $query->sum('total_amount');
    }

    protected function averageDailyRevenue(?int $branchId, int $days): float
    {
        $from = Carbon::today()->subDays($days);
        $total = $this->revenueForRange($branchId, $from, Carbon::today()->endOfDay());

        return $days > 0 ? $total / $days : 0;
    }
}
