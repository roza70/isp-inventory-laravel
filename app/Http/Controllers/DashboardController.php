<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\FaultyDevice;
use App\Models\StockAdjustment;
use App\Models\StockReceipt;
use App\Models\UsageInfo;
use App\Models\Warehouse;
use App\Models\WarehouseTransfer;
use App\Models\Wastage;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        // Device status summary
        $totalDevicesCount = Device::count();

        $inStockCount = Device::where('status', 'in_stock')->count();

        $inUseCount = Device::where('status', 'in_use')->count();

        $faultyCount = Device::where('status', 'faulty')->count();

        $writtenOffCount = Device::where('status', 'written_off')->count();

        $wastedCount = Device::where('status', 'wasted')->count();

        // Dashboard device details selected from a statistics card.
        $statusLabels = [
            'all' => 'All Devices',
            'in_stock' => 'In Stock',
            'in_use' => 'In Use',
            'faulty' => 'Faulty Devices',
            'written_off' => 'Written Off',
            'wasted' => 'Wasted',
        ];
        $requestedStatus = $request->query('details');
        $selectedStatus = is_string($requestedStatus)
            && array_key_exists($requestedStatus, $statusLabels)
                ? $requestedStatus
                : null;
        $selectedStatusLabel = $selectedStatus
            ? $statusLabels[$selectedStatus]
            : null;
        $selectedDevices = collect();
        $selectedModelSummary = collect();
        if ($selectedStatus !== null) {
            $selectedDevices = Device::with([
                'product',
                'warehouse',
                'usageInfos' => function ($query) {
                    $query->whereNull('return_date')
                        ->with('organization')
                        ->latest('issue_date');
                },
            ])
                ->when($selectedStatus !== 'all', function ($query) use ($selectedStatus) {
                    $query->where('status', $selectedStatus);
                })
                ->latest()
                ->get();
            $selectedModelSummary = $selectedDevices
                ->groupBy(fn ($device) => $device->product_id ?? 'unknown-'.$device->id)
                ->map(fn ($devices) => [
                    'model_name' => $devices->first()->product?->model_name ?? 'Unknown',
                    'brand' => $devices->first()->product?->brand ?? 'Unknown',
                    'type' => $devices->first()->product?->type ?? 'Unknown',
                    'new_quantity' => $devices->where('condition', 'new')->count(),
                    'old_quantity' => $devices->where('condition', 'old')->count(),
                    'quantity' => $devices->count(),
                ])
                ->values();
        }

        // The approved local demo data uses explicit serial prefixes to
        // distinguish reference-count devices from workflow-only examples.
        $referenceInventoryCount = Device::where('serial_number', 'like', 'DEMO-SN-REF-%')->count();

        $workflowOnlyCount = Device::where('serial_number', 'like', 'DEMO-SN-WORKFLOW-%')->count();

        $unclassifiedDeviceCount = Device::where(function ($query) {
            $query->whereNull('serial_number')
                ->orWhere(function ($query) {
                    $query->where('serial_number', 'not like', 'DEMO-SN-REF-%')
                        ->where('serial_number', 'not like', 'DEMO-SN-WORKFLOW-%');
                });
        })->count();

        $pendingWarehouseTransfersCount = WarehouseTransfer::where('approval_status', 'pending')->count();

        $pendingStockAdjustmentsCount = StockAdjustment::where('approval_status', 'pending')->count();

        $pendingWarehouseTransfers = WarehouseTransfer::with([
            'device.product',
            'fromWarehouse',
            'toWarehouse',
        ])
            ->where('approval_status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        $pendingStockAdjustments = StockAdjustment::with([
            'device.product',
            'product',
            'warehouse',
        ])
            ->where('approval_status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        // Product-wise stock summary
        $stockByProduct = Device::with('product')
            ->where('status', 'in_stock')
            ->get()
            ->groupBy('product_id')
            ->map(function ($devices) {
                $product = $devices->first()->product;

                return [
                    'brand' => $product?->brand ?? 'Unknown',
                    'model_name' => $product?->model_name ?? 'Unknown',
                    'type' => $product?->type ?? 'Unknown',
                    'stock_count' => $devices->count(),
                ];
            })
            ->values();

        // Count in-stock devices by their current warehouse in one aggregate query.
        $stockByWarehouse = Warehouse::query()
            ->leftJoin('devices', function ($join) {
                $join->on('warehouses.id', '=', 'devices.current_warehouse_id')
                    ->where('devices.status', '=', 'in_stock');
            })
            ->select('warehouses.id', 'warehouses.name')
            ->selectRaw('COUNT(devices.id) as stock_count')
            ->groupBy('warehouses.id', 'warehouses.name')
            ->orderBy('warehouses.name')
            ->get();

        // Aggregate actual issue and return dates in the database, keeping the
        // expression portable across the project's MySQL and SQLite connections.
        $monthExpression = match (DB::connection()->getDriverName()) {
            'sqlite' => fn (string $column) => "strftime('%Y-%m', {$column})",
            'pgsql' => fn (string $column) => "TO_CHAR({$column}, 'YYYY-MM')",
            default => fn (string $column) => "DATE_FORMAT({$column}, '%Y-%m')",
        };

        $issueMonthSql = $monthExpression('issue_date');
        $returnMonthSql = $monthExpression('return_date');

        $issuedByMonth = DB::table('usage_infos')
            ->selectRaw("{$issueMonthSql} as month, COUNT(*) as total")
            ->groupByRaw($issueMonthSql)
            ->orderBy('month')
            ->pluck('total', 'month');

        $returnedByMonth = DB::table('usage_infos')
            ->whereNotNull('return_date')
            ->selectRaw("{$returnMonthSql} as month, COUNT(*) as total")
            ->groupByRaw($returnMonthSql)
            ->orderBy('month')
            ->pluck('total', 'month');

        $trendMonths = $issuedByMonth->keys()
            ->merge($returnedByMonth->keys())
            ->unique()
            ->sort()
            ->values();

        $monthlyUsageTrend = collect();

        if ($trendMonths->isNotEmpty()) {
            $monthCursor = Carbon::parse($trendMonths->first() . '-01')->startOfMonth();
            $lastMonth = Carbon::parse($trendMonths->last() . '-01')->startOfMonth();

            while ($monthCursor->lte($lastMonth)) {
                $month = $monthCursor->format('Y-m');

                $monthlyUsageTrend->push([
                    'month' => $monthCursor->format('M Y'),
                    'issued' => (int) ($issuedByMonth[$month] ?? 0),
                    'returned' => (int) ($returnedByMonth[$month] ?? 0),
                ]);

                $monthCursor->addMonth();
            }
        }

        // Build a compact activity feed from persisted operational records.
        // Each source is limited before merging to keep dashboard queries small.
        $recentActivities = collect();

        $recentActivities = $recentActivities->merge(
            StockReceipt::with(['device.product', 'warehouse'])
                ->latest('received_date')
                ->limit(5)
                ->get()
                ->map(fn (StockReceipt $receipt) => [
                    'date' => Carbon::parse($receipt->received_date),
                    'activity' => 'Stock received',
                    'device' => $this->deviceLabel($receipt->device),
                    'identifier' => $this->deviceIdentifier($receipt->device),
                    'details' => 'Warehouse: '.($receipt->warehouse?->name ?? 'Unavailable'),
                    'status' => 'Received',
                    'tone' => 'success',
                ])
        );

        $recentActivities = $recentActivities->merge(
            UsageInfo::with(['device.product', 'organization'])
                ->latest('updated_at')
                ->limit(5)
                ->get()
                ->map(function (UsageInfo $usage) {
                    $returned = $usage->return_date !== null;

                    return [
                        'date' => Carbon::parse($returned ? $usage->return_date : $usage->issue_date),
                        'activity' => $returned ? 'Device returned' : 'Device issued',
                        'device' => $this->deviceLabel($usage->device),
                        'identifier' => $this->deviceIdentifier($usage->device),
                        'details' => 'Organization: '.($usage->organization?->name ?? 'Unavailable'),
                        'status' => $returned ? 'Returned' : 'In Use',
                        'tone' => $returned ? 'secondary' : 'primary',
                    ];
                })
        );

        $recentActivities = $recentActivities->merge(
            WarehouseTransfer::with(['device.product', 'fromWarehouse', 'toWarehouse'])
                ->latest('updated_at')
                ->limit(5)
                ->get()
                ->map(fn (WarehouseTransfer $transfer) => [
                    'date' => Carbon::parse($transfer->updated_at ?? $transfer->transfer_date),
                    'activity' => 'Warehouse transfer',
                    'device' => $this->deviceLabel($transfer->device),
                    'identifier' => $this->deviceIdentifier($transfer->device),
                    'details' => ($transfer->fromWarehouse?->name ?? 'Unknown').' to '.($transfer->toWarehouse?->name ?? 'Unknown'),
                    'status' => ucfirst((string) $transfer->approval_status),
                    'tone' => $transfer->approval_status === 'approved' ? 'success' : 'warning',
                ])
        );

        $recentActivities = $recentActivities->merge(
            StockAdjustment::with(['device.product', 'product', 'warehouse'])
                ->latest('updated_at')
                ->limit(5)
                ->get()
                ->map(function (StockAdjustment $adjustment) {
                    $device = $adjustment->device;
                    $product = $adjustment->product ?? $device?->product;

                    return [
                        'date' => Carbon::parse($adjustment->updated_at ?? $adjustment->adjustment_date),
                        'activity' => 'Stock adjustment',
                        'device' => trim(($product?->brand ? $product->brand.' ' : '').($product?->model_name ?? 'Inventory item')),
                        'identifier' => $adjustment->serial_number ?? $this->deviceIdentifier($device),
                        'details' => ucfirst((string) $adjustment->adjustment_type).': '.$adjustment->reason,
                        'status' => ucfirst((string) $adjustment->approval_status),
                        'tone' => $adjustment->approval_status === 'approved' ? 'success' : ($adjustment->approval_status === 'rejected' ? 'danger' : 'warning'),
                    ];
                })
        );

        $recentActivities = $recentActivities->merge(
            FaultyDevice::with('device.product')
                ->latest('updated_at')
                ->limit(5)
                ->get()
                ->map(fn (FaultyDevice $fault) => [
                    'date' => Carbon::parse($fault->updated_at ?? $fault->fault_date),
                    'activity' => 'Fault record',
                    'device' => $this->deviceLabel($fault->device),
                    'identifier' => $this->deviceIdentifier($fault->device),
                    'details' => $fault->fault_description,
                    'status' => ucwords(str_replace('_', ' ', (string) $fault->resolution_status)),
                    'tone' => in_array($fault->resolution_status, ['repaired', 'written_off'], true) ? 'secondary' : 'danger',
                ])
        );

        $recentActivities = $recentActivities->merge(
            Wastage::with('device.product')
                ->latest('wastage_date')
                ->limit(5)
                ->get()
                ->map(fn (Wastage $wastage) => [
                    'date' => Carbon::parse($wastage->wastage_date),
                    'activity' => 'Device wastage',
                    'device' => $this->deviceLabel($wastage->device),
                    'identifier' => $this->deviceIdentifier($wastage->device),
                    'details' => $wastage->reason,
                    'status' => 'Wasted',
                    'tone' => 'secondary',
                ])
        );

        $recentActivities = $recentActivities
            ->sortByDesc(fn (array $activity) => $activity['date']->getTimestamp())
            ->take(10)
            ->values();

        return view('dashboard', compact(
            'totalDevicesCount',
            'inStockCount',
            'inUseCount',
            'faultyCount',
            'writtenOffCount',
            'wastedCount',
            'selectedStatus',
            'selectedStatusLabel',
            'selectedDevices',
            'selectedModelSummary',
            'referenceInventoryCount',
            'workflowOnlyCount',
            'unclassifiedDeviceCount',
            'pendingWarehouseTransfersCount',
            'pendingStockAdjustmentsCount',
            'pendingWarehouseTransfers',
            'pendingStockAdjustments',
            'stockByProduct',
            'stockByWarehouse',
            'monthlyUsageTrend',
            'recentActivities'
        ));
    }

    private function deviceLabel(?Device $device): string
    {
        $product = $device?->product;
        $label = trim(($product?->brand ? $product->brand.' ' : '').($product?->model_name ?? ''));

        return $label !== '' ? $label : 'Device';
    }

    private function deviceIdentifier(?Device $device): string
    {
        return $device?->serial_number
            ?? $device?->mac_address
            ?? ($device ? 'Device #'.$device->id : 'Identifier unavailable');
    }
}
