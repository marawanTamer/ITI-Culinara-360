<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Expense;
use App\Models\Branch;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $branches = Branch::all();
        $branchId = $request->input('branch_id');
        $dateRange = $request->input('date_range', 'this_month');

        $query = Order::where('status', 'completed');
        $expenseQuery = Expense::query();

        if ($branchId) {
            $query->where('branch_id', $branchId);
            $expenseQuery->where('branch_id', $branchId);
        }

        $now = Carbon::now();
        switch ($dateRange) {
            case 'today':
                $query->whereDate('created_at', $now->toDateString());
                $expenseQuery->whereDate('created_at', $now->toDateString());
                break;
            case 'yesterday':
                $query->whereDate('created_at', $now->subDay()->toDateString());
                $expenseQuery->whereDate('created_at', Carbon::now()->subDay()->toDateString());
                break;
            case 'this_week':
                $query->whereBetween('created_at', [$now->startOfWeek()->toDateTimeString(), Carbon::now()->endOfWeek()->toDateTimeString()]);
                $expenseQuery->whereBetween('created_at', [Carbon::now()->startOfWeek()->toDateTimeString(), Carbon::now()->endOfWeek()->toDateTimeString()]);
                break;
            case 'this_year':
                $query->whereYear('created_at', $now->year);
                $expenseQuery->whereYear('created_at', $now->year);
                break;
            case 'this_month':
            default:
                $query->whereYear('created_at', $now->year)->whereMonth('created_at', $now->month);
                $expenseQuery->whereYear('created_at', $now->year)->whereMonth('created_at', $now->month);
                break;
        }

        $totalRevenue = (clone $query)->sum('total_amount');
        $totalOrders = (clone $query)->count();
        $totalExpenses = (clone $expenseQuery)->sum('amount');
        $netRevenue = $totalRevenue - $totalExpenses;
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Best selling items
        $bestSellingItems = \App\Models\OrderItem::selectRaw('menu_item_id, product_name_snapshot, sum(quantity) as total_quantity, sum(price * quantity) as total_revenue')
            ->whereIn('order_id', (clone $query)->pluck('id'))
            ->groupBy('menu_item_id', 'product_name_snapshot')
            ->orderByDesc('total_quantity')
            ->take(5)
            ->get();

        return view('admin.reports.index', compact(
            'branches', 'branchId', 'dateRange',
            'totalRevenue', 'totalOrders', 'totalExpenses', 'netRevenue', 'averageOrderValue', 'bestSellingItems'
        ));
    }

    public function export(Request $request)
    {
        $branchId = $request->input('branch_id');
        $dateRange = $request->input('date_range', 'this_month');

        $query = Order::with(['branch', 'user', 'orderItems'])->where('status', 'completed');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $now = Carbon::now();
        switch ($dateRange) {
            case 'today':
                $query->whereDate('created_at', $now->toDateString());
                break;
            case 'yesterday':
                $query->whereDate('created_at', $now->subDay()->toDateString());
                break;
            case 'this_week':
                $query->whereBetween('created_at', [$now->startOfWeek()->toDateTimeString(), Carbon::now()->endOfWeek()->toDateTimeString()]);
                break;
            case 'this_year':
                $query->whereYear('created_at', $now->year);
                break;
            case 'this_month':
            default:
                $query->whereYear('created_at', $now->year)->whereMonth('created_at', $now->month);
                break;
        }

        $orders = $query->get();

        $filename = "sales_report_" . date('Y-m-d_H-i') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Order ID', 'Date', 'Branch', 'Cashier', 'Type', 'Subtotal', 'Tax', 'Total Amount', 'Items'];

        $callback = function() use($orders, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($orders as $order) {
                $itemsNames = $order->orderItems->pluck('product_name_snapshot')->implode(' | ');
                $row = [
                    $order->id,
                    $order->created_at->format('M d, Y H:i'),
                    $order->branch->name ?? 'N/A',
                    $order->user->name ?? 'N/A',
                    $order->type,
                    $order->subtotal,
                    $order->tax,
                    $order->total_amount,
                    $itemsNames
                ];
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
