<?php

namespace App\Http\Controllers;

use App\Services\StockService;
use App\Models\UsageInfo;
use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ReportsController extends Controller
{
    /**
     * Display Available Stock Report with filters.
     */
    public function availableStock(Request $request, StockService $stockService)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:150',
            'brand' => 'nullable|string|max:150',
            'product_id' => 'nullable|integer|exists:products,id',
            'device_type' => 'nullable|string|max:150',
            'period' => 'nullable|in:all,weekly,monthly,custom',
            'start_date' => 'nullable|date|required_if:period,custom',
            'end_date' => 'nullable|date|after_or_equal:start_date|required_if:period,custom',
        ]);

        $data = $this->buildAvailableStockData($validated, $stockService);

        $brands = Product::query()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $products = Product::query()
            ->orderBy('brand')
            ->orderBy('model_name')
            ->get(['id', 'brand', 'model_name', 'type']);

        $deviceTypes = Product::query()
            ->whereNotNull('type')
            ->where('type', '!=', '')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('reports.available-stock', array_merge($data, [
            'brands' => $brands,
            'products' => $products,
            'deviceTypes' => $deviceTypes,
            'validated' => $validated,
        ]));
    }

    /**
     * Download filtered Available Stock Report as PDF.
     */
    public function downloadAvailableStock(Request $request, StockService $stockService)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:150',
            'brand' => 'nullable|string|max:150',
            'product_id' => 'nullable|integer|exists:products,id',
            'device_type' => 'nullable|string|max:150',
            'period' => 'nullable|in:all,weekly,monthly,custom',
            'start_date' => 'nullable|date|required_if:period,custom',
            'end_date' => 'nullable|date|after_or_equal:start_date|required_if:period,custom',
        ]);

        $data = $this->buildAvailableStockData($validated, $stockService);

        $pdf = Pdf::loadView('reports.available-stock-pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download(
            'available-stock-report-' . now()->format('Y-m-d') . '.pdf'
        );
    }

    /**
     * Build common Available Stock Report data for web and PDF.
     */
    private function buildAvailableStockData(array $validated, StockService $stockService): array
    {
        $period = $validated['period'] ?? 'all';

        $startDate = null;
        $endDate = null;

        if ($period === 'weekly') {
            $startDate = now()->startOfWeek()->toDateString();
            $endDate = now()->endOfWeek()->toDateString();
        } elseif ($period === 'monthly') {
            $startDate = now()->startOfMonth()->toDateString();
            $endDate = now()->endOfMonth()->toDateString();
        } elseif ($period === 'custom') {
            $startDate = $validated['start_date'];
            $endDate = $validated['end_date'];
        }

        $allStockSummary = $stockService->getAvailableStockSummary(
            $startDate,
            $endDate
        );

        $stockSummary = $allStockSummary->filter(function ($summary) use ($validated) {
            $product = $summary['product'];

            if (!$product) {
                return false;
            }

            if (
                !empty($validated['brand']) &&
                $product->brand !== $validated['brand']
            ) {
                return false;
            }

            if (
                !empty($validated['product_id']) &&
                (int) $product->id !== (int) $validated['product_id']
            ) {
                return false;
            }

            if (
                !empty($validated['device_type']) &&
                $product->type !== $validated['device_type']
            ) {
                return false;
            }

            if (!empty($validated['search'])) {
                $search = strtolower(trim($validated['search']));

                $searchableText = strtolower(implode(' ', [
                    $product->brand ?? '',
                    $product->model_name ?? '',
                    $product->type ?? '',
                    $summary['remarks'] ?? '',
                ]));

                if (!str_contains($searchableText, $search)) {
                    return false;
                }
            }

            return true;
        })->values();

        $allDeviceDetails = $stockService->getAvailableDeviceDetails(
            $startDate,
            $endDate
        );

        $selectedProductIds = $stockSummary
            ->map(function ($summary) {
                return $summary['product']->id;
            })
            ->filter()
            ->all();

        $deviceDetails = $allDeviceDetails
            ->whereIn('product_id', $selectedProductIds)
            ->values();

        $totalNew = $stockSummary->sum('new_quantity');
        $totalOld = $stockSummary->sum('old_quantity');
        $totalQuantity = $stockSummary->sum('total_quantity');
        $totalModels = $stockSummary->count();

        $reportNow = now()->timezone('Asia/Dhaka');

        $reportDate = $reportNow->format('d-m-Y');
        $generatedTime = $reportNow->format('h:i A');
        $generatedBy = auth()->user()?->name ?? 'System';

        $reportReference = 'ASR-' . $reportNow->format('Ymd-His')
            . '-' . strtoupper(Str::random(4));

        $filterSummary = [];

        if ($period === 'weekly') {
            $filterSummary[] = 'This Week';
        } elseif ($period === 'monthly') {
            $filterSummary[] = 'This Month';
        } elseif ($period === 'custom') {
            $filterSummary[] = 'From '
                . \Carbon\Carbon::parse($startDate)->format('d-m-Y')
                . ' to '
                . \Carbon\Carbon::parse($endDate)->format('d-m-Y');
        } else {
            $filterSummary[] = 'All Time';
        }

        if (!empty($validated['brand'])) {
            $filterSummary[] = 'Brand: ' . $validated['brand'];
        }

        if (!empty($validated['product_id'])) {
            $selectedProduct = Product::find($validated['product_id']);

            if ($selectedProduct) {
                $filterSummary[] = 'Model: ' . $selectedProduct->model_name;
            }
        }

        if (!empty($validated['device_type'])) {
            $filterSummary[] = 'Device Type: ' . $validated['device_type'];
        }

        if (!empty($validated['search'])) {
            $filterSummary[] = 'Search: ' . $validated['search'];
        }

        return compact(
            'stockSummary',
            'deviceDetails',
            'totalNew',
            'totalOld',
            'totalQuantity',
            'totalModels',
            'period',
            'startDate',
            'endDate',
            'reportDate',
            'generatedTime',
            'generatedBy',
            'reportReference',
            'filterSummary'
        );
    }

    /**
     * Display Product-wise and Date-wise Usage Report.
     */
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
        $currentlyInUse = $usageInfos->whereNull('return_date')->count();
        $returnedDevices = $usageInfos->whereNotNull('return_date')->count();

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

    /**
     * Download filtered Usage Report as PDF.
     */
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
        $currentlyInUse = $usageInfos->whereNull('return_date')->count();
        $returnedDevices = $usageInfos->whereNotNull('return_date')->count();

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
