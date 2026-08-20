<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;

class ExportService
{
    public function __construct(protected AnalyticsService $analytics) {}

    public function salesReportCsv(?int $branchId, array $range): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $summary = $this->analytics->reportSummary($branchId, $range);
        $branches = Branch::withSum(
            ['orders' => fn ($q) => $q->withoutGlobalScopes()->where('status', 'completed')->whereBetween('created_at', $range)],
            'total_amount'
        )->get();

        $filename = 'sales-report-'.now()->format('Y-m-d-His').'.csv';

        return Response::streamDownload(function () use ($summary, $branches, $range) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Culinara OS Sales Report']);
            fputcsv($out, ['Period', $range[0]->format('Y-m-d').' to '.$range[1]->format('Y-m-d')]);
            fputcsv($out, []);
            fputcsv($out, ['Metric', 'Value']);
            fputcsv($out, ['Total Revenue', number_format($summary['totalRevenue'], 2)]);
            fputcsv($out, ['Total Orders', $summary['totalOrders']]);
            fputcsv($out, ['Completed Orders', $summary['completedOrders']]);
            fputcsv($out, ['Cancelled Orders', $summary['cancelledOrders']]);
            fputcsv($out, ['Average Order Value', number_format($summary['averageOrderValue'], 2)]);
            fputcsv($out, ['Expenses', number_format($summary['expenses'], 2)]);
            fputcsv($out, ['Net Revenue', number_format($summary['netRevenue'], 2)]);
            fputcsv($out, []);
            fputcsv($out, ['Branch', 'Revenue']);
            foreach ($branches as $branch) {
                fputcsv($out, [$branch->name, number_format($branch->orders_sum_total_amount ?? 0, 2)]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Top Selling Items', 'Quantity', 'Revenue']);
            foreach ($summary['bestSellingItems'] as $item) {
                fputcsv($out, [
                    $item->menuItem?->name ?? 'Unknown',
                    $item->total_qty,
                    number_format($item->total_revenue, 2),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function salesReportPdf(?int $branchId, array $range): \Illuminate\Http\Response
    {
        $summary = $this->analytics->reportSummary($branchId, $range);
        $html = view('admin.reports.export-pdf', compact('summary', 'range', 'branchId'))->render();

        return response($html, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'inline; filename="sales-report-'.now()->format('Y-m-d').'.html"',
        ]);
    }
}
