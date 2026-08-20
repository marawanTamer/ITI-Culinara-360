<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\BranchInventory;
use App\Models\Expense;
use Carbon\Carbon;

class ManagerController extends Controller
{
    public function index()
    {
        $branchId = Auth::user()->branch_id;
        
        // Due to BranchScope, these are automatically filtered for the manager,
        // but explicitly setting it doesn't hurt.
        
        $todayOrdersQuery = Order::whereDate('created_at', Carbon::today());
        
        $todayOrders = $todayOrdersQuery->count();
        $todayRevenue = $todayOrdersQuery->where('status', 'completed')->sum('total_amount');
        
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'canceled')->count();
        
        $expenses = Expense::whereMonth('expense_date', Carbon::now()->month)->sum('amount');
        $estimatedProfit = $todayRevenue - ($expenses / 30); // Rough daily profit estimate
        
        $lowStockItems = BranchInventory::with('inventoryItem')
                            ->whereColumn('quantity', '<=', 'low_stock_threshold')
                            ->get();
                            
        // Best-selling products (simplified)
        $recentOrders = Order::with('items')->orderBy('created_at', 'desc')->take(10)->get();
        
        return view('manager.dashboard', compact(
            'todayOrders', 'todayRevenue', 'pendingOrders',
            'completedOrders', 'cancelledOrders', 'expenses',
            'estimatedProfit', 'lowStockItems', 'recentOrders'
        ));
    }
}
