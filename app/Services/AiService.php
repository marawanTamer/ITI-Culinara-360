<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Branch;
use App\Models\Order;
use App\Models\BranchInventory;

class AiService
{
    protected $apiKey;
    protected $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.6-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    public function askChatbot($question)
    {
        if (!$this->apiKey) {
            return "Please configure your GEMINI_API_KEY in the .env file.";
        }

        $context = "You are an intelligent AI assistant for the Culinara OS restaurant POS system.\n";
        $context .= "You must answer the user's questions based ONLY on the following real database information. Do NOT invent data.\n";
        $context .= "If the user asks a general greeting or question, answer naturally. If they ask about restaurant data not provided here, politely say you don't have that information.\n\n";

        $q = strtolower($question);
        
        // Products and categories context
        if (str_contains($q, 'product') || str_contains($q, 'menu') || str_contains($q, 'price') || str_contains($q, 'burger') || str_contains($q, 'drink') || str_contains($q, 'category') || str_contains($q, 'dessert') || str_contains($q, 'side') || str_contains($q, 'item') || str_contains($q, 'have') || str_contains($q, 'popular') || str_contains($q, 'expensive')) {
            $categories = \App\Models\Category::all();
            $menuItems = \App\Models\MenuItem::with('category')->get();
            $context .= "--- PRODUCTS & CATEGORIES ---\n";
            $context .= "Categories: " . $categories->pluck('name')->implode(', ') . "\n";
            foreach($menuItems as $item) {
                $catName = $item->category ? $item->category->name : 'Uncategorized';
                $context .= "- {$item->name} (Category: {$catName}, Price: \${$item->price}, Desc: {$item->description})\n";
            }
            $context .= "\n";
        }

        // Orders, Sales, Revenue context
        if (str_contains($q, 'sale') || str_contains($q, 'revenue') || str_contains($q, 'order') || str_contains($q, 'today') || str_contains($q, 'takeaway') || str_contains($q, 'dine-in') || str_contains($q, 'popular') || str_contains($q, 'best-selling') || str_contains($q, 'branch') || str_contains($q, 'month') || str_contains($q, 'week')) {
            $orderQuery = Order::query();
            $timeframeOrders = 'TODAY';

            if (str_contains($q, 'month') || str_contains($q, 'شهر')) {
                $orderQuery->whereMonth('created_at', today()->month)->whereYear('created_at', today()->year);
                $timeframeOrders = 'THIS MONTH';
            } elseif (str_contains($q, 'week') || str_contains($q, 'اسبوع')) {
                $orderQuery->whereBetween('created_at', [today()->startOfWeek(), today()->endOfWeek()]);
                $timeframeOrders = 'THIS WEEK';
            } elseif (str_contains($q, 'year') || str_contains($q, 'سنة') || str_contains($q, 'عام')) {
                $orderQuery->whereYear('created_at', today()->year);
                $timeframeOrders = 'THIS YEAR';
            } else {
                $orderQuery->whereDate('created_at', today());
            }

            $periodOrders = $orderQuery->get();
            $totalOrders = $periodOrders->count();
            $totalRevenue = $periodOrders->sum('total_amount');
            $takeawayCount = $periodOrders->where('type', 'Takeaway')->count();
            $dineInCount = $periodOrders->where('type', 'Dine-in')->count();
            
            $context .= "--- SALES & ORDERS ({$timeframeOrders}) ---\n";
            $context .= "Total Orders: {$totalOrders}\n";
            $context .= "Total Revenue: \${$totalRevenue}\n";
            $context .= "Takeaway Orders: {$takeawayCount}\n";
            $context .= "Dine-in Orders: {$dineInCount}\n";
            
            // Best selling items
            $bestSelling = \App\Models\OrderItem::with('menuItem')
                ->select('menu_item_id', \Illuminate\Support\Facades\DB::raw('SUM(quantity) as total_quantity'))
                ->groupBy('menu_item_id')
                ->orderByDesc('total_quantity')
                ->take(5)
                ->get();
            
            if ($bestSelling->count() > 0) {
                $context .= "Best Selling Products All-Time: ";
                $bestProducts = [];
                foreach($bestSelling as $bs) {
                    if ($bs->menuItem) {
                        $bestProducts[] = $bs->menuItem->name . " (" . $bs->total_quantity . " sold)";
                    }
                }
                $context .= implode(', ', $bestProducts) . "\n";
            }
            $context .= "\n";
        }

        // Inventory and stock context
        if (str_contains($q, 'stock') || str_contains($q, 'inventory') || str_contains($q, 'low')) {
            $lowStock = BranchInventory::with(['branch', 'inventoryItem'])
                        ->where('quantity', '<=', 20)->get();
            $context .= "--- INVENTORY (LOW STOCK) ---\n";
            if ($lowStock->count() > 0) {
                foreach($lowStock as $stock) {
                    $itemName = $stock->inventoryItem ? $stock->inventoryItem->name : 'Unknown Item';
                    $branchName = $stock->branch ? $stock->branch->name : 'Unknown Branch';
                    $context .= "- {$itemName} at {$branchName} (Qty: {$stock->quantity})\n";
                }
            } else {
                $context .= "No items are currently low in stock.\n";
            }
            $context .= "\n";
        }

        // Branch Summaries, Profit and Loss Context
        if (str_contains($q, 'report') || str_contains($q, 'summar') || str_contains($q, 'profit') || str_contains($q, 'loss') || str_contains($q, 'percentage') || str_contains($q, 'ملخص') || str_contains($q, 'تقرير') || str_contains($q, 'ارباح') || str_contains($q, 'خسار') || str_contains($q, 'ريبورت')) {
            $query = \App\Models\BranchReport::with('branch');
            
            $timeframe = 'TODAY';
            if (str_contains($q, 'month') || str_contains($q, 'شهر')) {
                $query->whereMonth('report_date', today()->month)->whereYear('report_date', today()->year);
                $timeframe = 'THIS MONTH';
            } elseif (str_contains($q, 'week') || str_contains($q, 'اسبوع')) {
                $query->whereBetween('report_date', [today()->startOfWeek(), today()->endOfWeek()]);
                $timeframe = 'THIS WEEK';
            } elseif (str_contains($q, 'year') || str_contains($q, 'سنة') || str_contains($q, 'عام')) {
                $query->whereYear('report_date', today()->year);
                $timeframe = 'THIS YEAR';
            } else {
                $query->where('report_date', today()->toDateString());
            }

            $reports = $query->get();
            $context .= "--- BRANCH FINANCIAL SUMMARY & REPORTS ({$timeframe}) ---\n";
            
            if ($reports->count() > 0) {
                $aggregated = $reports->groupBy('branch_id')->map(function($branchReports) {
                    $totalRev = $branchReports->sum('total_revenue');
                    $totalExp = $branchReports->sum('total_expenses');
                    $net = $branchReports->sum('net_profit');
                    $orders = $branchReports->sum('total_orders');
                    $percentage = $totalRev > 0 ? round(($net / $totalRev) * 100, 2) : 0;
                    
                    return (object)[
                        'branch_name' => $branchReports->first()->branch->name,
                        'total_revenue' => $totalRev,
                        'total_expenses' => $totalExp,
                        'net_profit' => $net,
                        'profit_percentage' => $percentage,
                        'total_orders' => $orders
                    ];
                });

                foreach($aggregated as $report) {
                    $context .= "Branch: {$report->branch_name}\n";
                    $context .= " - Total Revenue: \${$report->total_revenue}\n";
                    $context .= " - Total Expenses: \${$report->total_expenses}\n";
                    $context .= " - Net Profit/Loss: \${$report->net_profit}\n";
                    $context .= " - Profit/Loss Percentage: {$report->profit_percentage}%\n";
                    $context .= " - Total Orders: {$report->total_orders}\n";
                    $context .= "----------\n";
                }
                $context .= "\nBased on the above aggregated financial data for {$timeframe}, please provide a comprehensive summary of all branches. Calculate total profits, point out the most and least profitable branches, explain the profit/loss percentages, and give an overall report of the business in Arabic or English based on the user's language.\n\n";
            } else {
                $context .= "No branch reports have been generated for {$timeframe} yet. Please inform the user that data is unavailable for this timeframe.\n\n";
            }
        }

        $context .= "User's Question: " . $question;

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $context]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.2
            ]
        ];

        try {
            $response = Http::timeout(60)->post($this->apiUrl . '?key=' . $this->apiKey, $payload);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text') ?? "No response from AI.";
            }

            return "Error connecting to AI: " . $response->json('error.message', 'Unknown API error');
        } catch (\Exception $e) {
            return "Error: Could not connect to the AI service. " . $e->getMessage();
        }
    }

    public function generateSalesForecast()
    {
        if (!$this->apiKey) return "API Key missing.";
        
        $orders = Order::select('created_at', 'total_amount', 'branch_id')->get();
        
        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => "Analyze this order data and predict sales trends for this weekend. Data: " . json_encode($orders)]
                    ]
                ]
            ]
        ];
        
        $response = Http::post($this->apiUrl . '?key=' . $this->apiKey, $payload);
        return $response->successful() ? $response->json('candidates.0.content.parts.0.text') : "Error.";
    }

    public function optimizeInventory()
    {
        if (!$this->apiKey) return "API Key missing.";
        
        $inventory = BranchInventory::with(['branch', 'inventoryItem'])->get();
        
        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => "Identify low stock items in these branches and suggest transferring surplus from other branches. Data: " . json_encode($inventory)]
                    ]
                ]
            ]
        ];
        
        $response = Http::post($this->apiUrl . '?key=' . $this->apiKey, $payload);
        return $response->successful() ? $response->json('candidates.0.content.parts.0.text') : "Error.";
    }
}
