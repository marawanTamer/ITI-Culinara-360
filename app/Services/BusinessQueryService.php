<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\BranchInventory;
use App\Models\Expense;
use App\Models\Order;
use Carbon\Carbon;

class BusinessQueryService
{
    public function __construct(protected AnalyticsService $analytics) {}

    public function answer(string $question): ?string
    {
        $q = strtolower($question);

        if (str_contains($q, 'today') && (str_contains($q, 'revenue') || str_contains($q, 'sales'))) {
            $revenue = Order::withoutGlobalScopes()
                ->where('status', 'completed')
                ->whereDate('created_at', today())
                ->sum('total_amount');

            return 'Today\'s total revenue is $'.number_format($revenue, 2).'.';
        }

        if (str_contains($q, 'last month') && (str_contains($q, 'revenue') || str_contains($q, 'sales'))) {
            $from = Carbon::now()->subMonth()->startOfMonth();
            $to = Carbon::now()->subMonth()->endOfMonth();
            $revenue = Order::withoutGlobalScopes()
                ->where('status', 'completed')
                ->whereBetween('created_at', [$from, $to])
                ->sum('total_amount');

            return 'Last month\'s revenue was $'.number_format($revenue, 2).'.';
        }

        if ((str_contains($q, 'this month') || str_contains($q, 'month')) && str_contains($q, 'expense')) {
            $expenses = Expense::query()
                ->whereMonth('expense_date', Carbon::now()->month)
                ->whereYear('expense_date', Carbon::now()->year)
                ->sum('amount');

            return 'Total expenses this month are $'.number_format($expenses, 2).'.';
        }

        if (str_contains($q, 'most money') || str_contains($q, 'highest sales') || str_contains($q, 'best performing branch')) {
            $branch = $this->analytics->topBranches(1)->first();
            if (! $branch) {
                return 'No branch sales data is available yet.';
            }

            return "The top-performing branch this period is {$branch->name} with $".number_format($branch->orders_sum_total_amount ?? 0, 2).' in revenue.';
        }

        if (str_contains($q, 'lowest sales') || str_contains($q, 'worst performing')) {
            $branch = Branch::withSum(['orders' => fn ($q) => $q->withoutGlobalScopes()->where('status', 'completed')], 'total_amount')
                ->orderBy('orders_sum_total_amount')
                ->first();
            if (! $branch) {
                return 'No branch sales data is available yet.';
            }

            return "The branch with the lowest sales is {$branch->name} with $".number_format($branch->orders_sum_total_amount ?? 0, 2).' in revenue.';
        }

        if (str_contains($q, 'best selling') || str_contains($q, 'best-selling') || str_contains($q, 'top selling')) {
            $items = $this->analytics->bestSellingItems(null, null, 3);
            if ($items->isEmpty()) {
                return 'No sales data available yet to determine best-selling items.';
            }
            $list = $items->map(fn ($i) => ($i->menuItem?->name ?? 'Unknown')." ({$i->total_qty} sold)")->implode(', ');

            return "Best selling items: {$list}.";
        }

        if (str_contains($q, 'low stock') || str_contains($q, 'low in stock')) {
            $items = BranchInventory::withoutGlobalScopes()
                ->with(['branch', 'inventoryItem'])
                ->whereColumn('quantity', '<=', 'low_stock_threshold')
                ->take(10)
                ->get();

            if ($items->isEmpty()) {
                return 'No items are currently below the low stock threshold.';
            }

            $list = $items->map(fn ($s) => "{$s->inventoryItem?->name} at {$s->branch?->name} (qty: {$s->quantity})")->implode('; ');

            return "Low stock items: {$list}.";
        }

        if (preg_match('/how many orders.*(cairo|alex|giza|mansoura|new cairo)/i', $q, $m)) {
            $branchName = ucwords(strtolower($m[1])).' Branch';
            $branch = Branch::where('name', 'like', '%'.$m[1].'%')->first();
            if (! $branch) {
                return "I couldn't find a branch matching \"{$m[1]}\".";
            }
            $count = Order::withoutGlobalScopes()
                ->where('branch_id', $branch->id)
                ->whereDate('created_at', today())
                ->count();

            return "{$branch->name} received {$count} orders today.";
        }

        if (str_contains($q, 'promote') || str_contains($q, 'should i promote')) {
            $items = $this->analytics->bestSellingItems(null, null, 2);
            $lowStock = BranchInventory::withoutGlobalScopes()
                ->whereColumn('quantity', '<=', 'low_stock_threshold')
                ->count();

            $suggestion = $items->isNotEmpty()
                ? 'Consider promoting '.$items->first()->menuItem?->name.' based on sales trends.'
                : 'Add more menu items and sales history to get promotion recommendations.';

            if ($lowStock > 0) {
                $suggestion .= " Note: {$lowStock} inventory items are low in stock — ensure supply before heavy promotion.";
            }

            return $suggestion;
        }

        return null;
    }
}
