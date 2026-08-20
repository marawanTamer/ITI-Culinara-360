<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\AiInsight;
use App\Models\Branch;
use Carbon\Carbon;
use App\Services\AiService;

class GenerateDailyAiInsights extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-daily-ai-insights';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Aggregates previous day sales and generates AI insights for the owner and branches';

    /**
     * Execute the console command.
     */
    public function handle(AiService $aiService)
    {
        $yesterday = Carbon::yesterday();
        $orders = Order::whereDate('created_at', $yesterday)->where('status', 'completed')->get();

        $totalRevenue = $orders->sum('total_amount');
        
        if ($orders->isEmpty()) {
            $this->info("No orders found for yesterday.");
            return;
        }

        $context = "Analyze the following sales data for yesterday ({$yesterday->toDateString()}):\n";
        $context .= "Total Revenue: \${$totalRevenue}\n";
        $context .= "Total Orders: " . $orders->count() . "\n";
        
        $branchGroups = $orders->groupBy('branch_id');
        foreach ($branchGroups as $branchId => $branchOrders) {
            $branch = Branch::find($branchId);
            $branchRevenue = $branchOrders->sum('total_amount');
            $context .= "Branch {$branch->name}: \${$branchRevenue} (Orders: {$branchOrders->count()})\n";
        }

        $context .= "\nProvide a concise 2-sentence summary of the performance.";

        $insightText = $aiService->askChatbot($context);

        AiInsight::create([
            'branch_id' => null, // Global insight
            'insight_text' => $insightText,
            'type' => 'daily_summary'
        ]);

        $this->info("Daily AI insight generated successfully.");
    }
}
