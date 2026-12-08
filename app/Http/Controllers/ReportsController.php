<?php

namespace App\Http\Controllers;

use App\Services\StockService;
use App\Models\UsageInfo;
use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportsController extends Controller
{
    // Display Available Stock Report
    public function availableStock(StockService $stockService)
    {
        $stockSummary = $stockService->getAvailableStockSummary();

        $totalNew = $stockSummary->sum('new_quantity');
        $totalOld = $stockSummary->sum('old_quantity');
        $totalQuantity = $stockSummary->sum('total_quantity');

        return view('reports.available-stock', compact(
            'stockSummary',
            'totalNew',
            'totalOld',
            'totalQuantity'
        ));
    }

    // Display Product-wise and Date-wise Usage Report
    public function usageReport(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|integer|exists:products,id',
            'period' => 'nullable|in:all,weekly,monthly,custom',
            'start_date' => 'nullable|date|required_if:period,custom',
            'end_date' => 'nullable|date|after_or_equal:start_date|required_if:period,custom',
        ]);

        $products = Product::orderBy('model_name')->get();

        $selectedProduct = !empty($validated['product_id'])
            ? Product::find($validated['product_id'])
            : null;

        $period = $validated['period'] ?? 'all';

        $usageQuery = UsageInfo::with([
            'device.product',
            'organization'
        ]);

        // Filter by Product
        if ($selectedProduct) {
            $usageQuery->whereHas('device', function ($query) use ($selectedProduct) {
                $query->where('product_id', $selectedProduct->id);
            });
        }

        // Filter by reporting period using issue date
        if ($period === 'weekly') {
            $usageQuery->whereBetween('issue_date', [
                now()->startOfWeek()->toDateString(),
                now()->endOfWeek()->toDateString(),
            ]);
        } elseif ($period === 'monthly') {
            $usageQuery->whereBetween('issue_date', [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ]);
        } elseif ($period === 'custom') {
            $usageQuery->whereBetween('issue_date', [
                $validated['start_date'],
                $validated['end_date'],
            ]);
        }

        $usageInfos = $usageQuery->latest()->get();

        $totalUsageRecords = $usageInfos->count();

        $currentlyInUse = $usageInfos
            ->whereNull('return_date')
            ->count();

        $returnedDevices = $usageInfos
            ->whereNotNull('return_date')
            ->count();

        return view('reports.usage', compact(
            'usageInfos',
            'totalUsageRecords',
            'currentlyInUse',
            'returnedDevices',
            'products',
            'selectedProduct',
            'period'
        ));
    }
    // Download filtered Usage Report as PDF
    public function downloadUsageReport(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|integer|exists:products,id',
            'period' => 'nullable|in:all,weekly,monthly,custom',
            'start_date' => 'nullable|date|required_if:period,custom',
            'end_date' => 'nullable|date|after_or_equal:start_date|required_if:period,custom',
        ]);

        $selectedProduct = !empty($validated['product_id'])
            ? Product::find($validated['product_id'])
            : null;

        $period = $validated['period'] ?? 'all';

        $usageQuery = UsageInfo::with([
            'device.product',
            'organization'
        ]);

        if ($selectedProduct) {
            $usageQuery->whereHas('device', function ($query) use ($selectedProduct) {
                $query->where('product_id', $selectedProduct->id);
            });
        }

        if ($period === 'weekly') {
            $usageQuery->whereBetween('issue_date', [
                now()->startOfWeek()->toDateString(),
                now()->endOfWeek()->toDateString(),
            ]);
        } elseif ($period === 'monthly') {
            $usageQuery->whereBetween('issue_date', [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString(),
            ]);
        } elseif ($period === 'custom') {
            $usageQuery->whereBetween('issue_date', [
                $validated['start_date'],
                $validated['end_date'],
            ]);
        }

        $usageInfos = $usageQuery->latest()->get();

        $totalUsageRecords = $usageInfos->count();

        $currentlyInUse = $usageInfos
            ->whereNull('return_date')
            ->count();

        $returnedDevices = $usageInfos
            ->whereNotNull('return_date')
            ->count();

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $pdf = Pdf::loadView('reports.usage-pdf', compact(
            'usageInfos',
            'totalUsageRecords',
            'currentlyInUse',
            'returnedDevices',
            'selectedProduct',
            'period',
            'startDate',
            'endDate'
        ))->setPaper('a4', 'landscape');

        return $pdf->download(
            'usage-report-' . now()->format('Y-m-d') . '.pdf'
        );
    }
}
