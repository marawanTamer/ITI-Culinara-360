<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\BranchInventory;
use App\Models\Expense;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function dateRange(string $period, ?string $from = null, ?string $to = null): array
    {
        return match ($period) {
            'today' => [Carbon::today()->startOfDay(), Carbon::today()->endOfDay()],
            'yesterday' => [Carbon::yesterday()->startOfDay(), Carbon::yesterday()->endOfDay()],
            'week' => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            'month' => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
            'year' => [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()],
            'custom' => [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ],
            default => [Carbon::today()->startOfDay(), Carbon::today()->endOfDay()],
        };
    }

    public function orderQuery(?int $branchId = null, ?array $range = null, ?string $status = null)
    {
        $query = Order::withoutGlobalScopes()->query();

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        if ($range) {
            $query->whereBetween('created_at', $range);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query;
    }

    public function dashboardMetrics(?int $branchId = null): array
    {
        $completed = $this->orderQuery($branchId)->where('status', 'completed');
        $today = (clone $completed)->whereDate('created_at', Carbon::today());

        return [
            'totalRevenue' => (clone $completed)->sum('total_amount'),
            'todayRevenue' => (clone $today)->sum('total_amount'),
            'ordersCount' => (clone $completed)->count(),
            'todayOrders' => (clone $today)->count(),
            'branchesCount' => Branch::where('status', 'open')->count(),
            'lowStockCount' => $this->lowStockQuery($branchId)->count(),
        ];
    }

    public function lowStockQuery(?int $branchId = null)
    {
        $query = BranchInventory::withoutGlobalScopes()
            ->whereColumn('quantity', '<=', 'low_stock_threshold');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query;
    }

    public function topBranches(int $limit = 5)
    {
        return Branch::withSum(['orders' => fn ($q) => $q->withoutGlobalScopes()->where('status', 'completed')], 'total_amount')
            ->orderByDesc('orders_sum_total_amount')
            ->take($limit)
            ->get();
    }

    public function bestSellingItems(?int $branchId = null, ?array $range = null, int $limit = 10)
    {
        $query = OrderItem::query()
            ->select('menu_item_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(quantity * price) as total_revenue'))
            ->groupBy('menu_item_id')
            ->orderByDesc('total_qty');

        if ($branchId || $range) {
            $query->whereIn('order_id', function ($sub) use ($branchId, $range) {
                $sub->select('id')->from('orders')->where('status', 'completed');
                if ($branchId) {
                    $sub->where('branch_id', $branchId);
                }
                if ($range) {
                    $sub->whereBetween('created_at', $range);
                }
            });
        }

        return $query->with('menuItem')->take($limit)->get();
    }

    public function reportSummary(?int $branchId, array $range, ?string $status = null): array
    {
        $orders = $this->orderQuery($branchId, $range, $status);
        $completed = (clone $orders)->where('status', 'completed');
        $cancelled = (clone $orders)->where('status', 'canceled');

        $revenue = (clone $completed)->sum('total_amount');
        $orderCount = (clone $orders)->count();
        $completedCount = (clone $completed)->count();

        $expenseQuery = Expense::query();
        if ($branchId) {
            $expenseQuery->where('branch_id', $branchId);
        }
        $expenseQuery->whereBetween('expense_date', [
            $range[0]->toDateString(),
            $range[1]->toDateString(),
        ]);
        $expenses = $expenseQuery->sum('amount');

        return [
            'totalRevenue' => $revenue,
            'totalOrders' => $orderCount,
            'completedOrders' => $completedCount,
            'cancelledOrders' => (clone $cancelled)->count(),
            'averageOrderValue' => $completedCount > 0 ? $revenue / $completedCount : 0,
            'expenses' => $expenses,
            'netRevenue' => $revenue - $expenses,
            'bestSellingItems' => $this->bestSellingItems($branchId, $range),
            'bestBranch' => $this->topBranches(1)->first(),
        ];
    }

    public function recentActivity(int $limit = 10): array
    {
        $activities = [];

        $recentOrders = Order::withoutGlobalScopes()->with('branch')->latest()->take(5)->get();
        foreach ($recentOrders as $order) {
            $activities[] = [
                'type' => 'order',
                'icon' => 'receipt_long',
                'color' => 'green',
                'title' => 'Order',
                'message' => "Order #{$order->id} at {$order->branch?->name}",
                'time' => $order->created_at,
            ];
        }

        $lowStock = $this->lowStockQuery()->with(['branch', 'inventoryItem'])->take(3)->get();
        foreach ($lowStock as $stock) {
            $activities[] = [
                'type' => 'alert',
                'icon' => 'warning',
                'color' => 'orange',
                'title' => 'Alert',
                'message' => "Low stock: {$stock->inventoryItem?->name} at {$stock->branch?->name}",
                'time' => $stock->updated_at,
            ];
        }

        usort($activities, fn ($a, $b) => $b['time'] <=> $a['time']);

        return array_slice($activities, 0, $limit);
    }
}
