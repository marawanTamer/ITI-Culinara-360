<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Expense;
use App\Models\Order;
use App\Models\User;
use App\Services\AnalyticsService;
use App\Services\ForecastService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, AnalyticsService $analytics, ForecastService $forecast)
    {
        $branchFilter = $request->query('branch_id') ? (int) $request->query('branch_id') : null;
        $period = $request->query('period', 'week');

        $metrics = $analytics->dashboardMetrics($branchFilter);
        extract($metrics);

        $totalRevenue = $metrics['totalRevenue'];
        $ordersCount = $metrics['ordersCount'];
        $todayOrders = $metrics['todayOrders'];
        $branchesCount = $metrics['branchesCount'];
        $lowStockCount = $metrics['lowStockCount'];
        $usersCount = $lowStockCount;

        $expensesTotal = Expense::when($branchFilter, fn ($q) => $q->where('branch_id', $branchFilter))->sum('amount');
        $estimatedProfit = $totalRevenue - $expensesTotal;
        $monthlyRevenue = Order::withoutGlobalScopes()
            ->where('status', 'completed')
            ->when($branchFilter, fn ($q) => $q->where('branch_id', $branchFilter))
            ->whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->sum('total_amount');
        $todayRevenue = $metrics['todayRevenue'];
        $averageOrderValue = $ordersCount > 0 ? $totalRevenue / $ordersCount : 0;

        $topBranches = $analytics->topBranches(5);
        $branches = Branch::all();
        $activities = $analytics->recentActivity(10);
        $chartData = $forecast->weeklyChart($branchFilter, $period);

        return view('admin.dashboard', compact(
            'totalRevenue', 'todayRevenue', 'monthlyRevenue', 'ordersCount', 'todayOrders',
            'averageOrderValue', 'expensesTotal', 'estimatedProfit', 'branchesCount',
            'lowStockCount', 'usersCount', 'topBranches', 'branches', 'branchFilter',
            'activities', 'chartData', 'period'
        ));
    }
}
