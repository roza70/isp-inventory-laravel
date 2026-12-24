<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\Device;
use App\Models\Product;
use App\Models\Organization;
use App\Models\UsageInfo;
use App\Models\Warehouse;
use App\Models\StockReceipt;
use App\Models\WarehouseTransfer;
use App\Models\StockAdjustment;
use App\Services\InventoryScopeService;

class InventoryController extends Controller
{
    public function index(
        Request $request,
        InventoryScopeService $inventoryScope
    ) {
        $query = Device::query();

        $inventoryScope->applyToDevices($query);

        // Apply all Search Inventory filters
        $this->applyInventoryFilters($query, $request);

        // Filtered devices
        $devices = (clone $query)
            ->with(['product', 'warehouse'])
            ->latest()
            ->get();

        // Summary counts
        $totalDevices = (clone $query)->count();
        $inStock = (clone $query)->where('status', 'in_stock')->count();
        $inUse = (clone $query)->where('status', 'in_use')->count();
        $faulty = (clone $query)->where('status', 'faulty')->count();
        $newDevices = (clone $query)->where('condition', 'new')->count();
        $oldDevices = (clone $query)->where('condition', 'old')->count();

        // Brand-wise breakdown
        $brandBreakdown = (clone $query)
            ->join('products', 'devices.product_id', '=', 'products.id')
            ->selectRaw("
                COALESCE(NULLIF(products.brand, ''), 'Unknown') AS label,
                COUNT(devices.id) AS total
            ")
            ->groupBy('products.brand')
            ->orderBy('label')
            ->get();

        // Model-wise breakdown
        $modelBreakdown = (clone $query)
            ->join('products', 'devices.product_id', '=', 'products.id')
            ->selectRaw("
                products.id AS product_id,
                products.brand AS brand,
                products.model_name AS model_name,
                products.type AS device_type,
                COUNT(devices.id) AS total
            ")
            ->groupBy(
                'products.id',
                'products.brand',
                'products.model_name',
                'products.type'
            )
            ->orderBy('products.brand')
            ->orderBy('products.model_name')
            ->get();

        // Device type breakdown
        $typeBreakdown = (clone $query)
            ->join('products', 'devices.product_id', '=', 'products.id')
            ->selectRaw("
                COALESCE(NULLIF(products.type, ''), 'Unknown') AS label,
                COUNT(devices.id) AS total
            ")
            ->groupBy('products.type')
            ->orderBy('label')
            ->get();

        // Status breakdown
        $statusBreakdown = (clone $query)
            ->selectRaw("
                devices.status AS label,
                COUNT(devices.id) AS total
            ")
            ->groupBy('devices.status')
            ->orderBy('devices.status')
            ->get();

        // Warehouse breakdown
        $warehouseBreakdown = (clone $query)
            ->leftJoin(
                'warehouses',
                'devices.current_warehouse_id',
                '=',
                'warehouses.id'
            )
            ->selectRaw("
                devices.current_warehouse_id AS warehouse_id,
                COALESCE(warehouses.name, 'Not Assigned') AS label,
                COUNT(devices.id) AS total
            ")
            ->groupBy(
                'devices.current_warehouse_id',
                'warehouses.name'
            )
            ->orderBy('label')
            ->get();

        // Organization-wise active device count
        $organizations = Organization::query()
            ->withCount([
                'usageInfos as active_devices_count' => function ($usageQuery) use (
                    $inventoryScope,
                    $request
                ) {
                    $usageQuery
                        ->whereNull('return_date')
                        ->whereHas('device', function ($deviceQuery) use (
                            $inventoryScope,
                            $request
                        ) {
                            $deviceQuery->where('status', 'in_use');

                            $inventoryScope->applyToDevices($deviceQuery);

                            $this->applyInventoryFilters(
                                $deviceQuery,
                                $request
                            );
                        });
                },
            ])
            ->orderBy('name')
            ->get();

        // Filter options - shared scope only
        $brandQuery = Product::query()
            ->whereNotNull('brand')
            ->where('brand', '!=', '');

        $inventoryScope->applyToProducts($brandQuery);

        $brands = $brandQuery
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $deviceTypeQuery = Product::query()
            ->whereNotNull('type')
            ->where('type', '!=', '');

        $inventoryScope->applyToProducts($deviceTypeQuery);

        $deviceTypes = $deviceTypeQuery
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        // Model options - shared scope only
        $modelOptionsQuery = Product::query()
            ->whereNotNull('model_name')
            ->where('model_name', '!=', '');

        $inventoryScope->applyToProducts($modelOptionsQuery);

        $modelOptions = $modelOptionsQuery
            ->select('brand', 'model_name')
            ->distinct()
            ->orderBy('brand')
            ->orderBy('model_name')
            ->get();

        // Recent Inventory Movements
        $recentMovements = collect();

        // Stock received
        $receiptQuery = StockReceipt::with([
            'device.product',
            'warehouse',
        ]);

        $inventoryScope->applyToDeviceActivity($receiptQuery);

        $receiptQuery->whereHas('device', function ($deviceQuery) use ($request) {
            $this->applyInventoryFilters($deviceQuery, $request);
        });

        $recentMovements = $recentMovements->merge(
            $receiptQuery
                ->latest('received_date')
                ->limit(20)
                ->get()
                ->map(function ($receipt) {
                    return [
                        'date' => Carbon::parse($receipt->received_date),
                        'type' => 'Received',
                        'description' => 'New device received',
                        'device' => $receipt->device,
                        'product_name' => null,
                        'location' => $receipt->warehouse?->name ?? 'Unknown',
                        'details' => 'Stock received into warehouse',
                    ];
                })
        );

        // Device issue and return
        $usageQuery = UsageInfo::with([
            'device.product',
            'organization',
            'fromWarehouse',
            'returnWarehouse',
        ])
            ->where(function ($usageQuery) {
                $usageQuery
                    ->whereNotNull('issue_date')
                    ->orWhereNotNull('return_date');
            });

        $inventoryScope->applyToDeviceActivity($usageQuery);

        $usageQuery->whereHas('device', function ($deviceQuery) use ($request) {
            $this->applyInventoryFilters($deviceQuery, $request);
        });

        $usageRecords = $usageQuery
            ->latest('issue_date')
            ->limit(20)
            ->get();

        foreach ($usageRecords as $usage) {
            if ($usage->issue_date) {
                $recentMovements->push([
                    'date' => Carbon::parse($usage->issue_date),
                    'type' => 'Issued',
                    'description' => 'Device issued to organization',
                    'device' => $usage->device,
                    'product_name' => null,
                    'location' => $usage->organization?->name ?? 'Unknown',
                    'details' => $usage->received_by
                        ? 'Received by ' . $usage->received_by
                        : 'Device issued',
                ]);
            }

            if ($usage->return_date) {
                $recentMovements->push([
                    'date' => Carbon::parse($usage->return_date),
                    'type' => 'Returned',
                    'description' => 'Device returned to inventory',
                    'device' => $usage->device,
                    'product_name' => null,
                    'location' => $usage->returnWarehouse?->name ?? 'Warehouse',
                    'details' => 'Device returned',
                ]);
            }
        }

        // Approved warehouse transfers
        $transferQuery = WarehouseTransfer::with([
            'device.product',
            'fromWarehouse',
            'toWarehouse',
        ])
            ->where('approval_status', 'approved');

        $inventoryScope->applyToDeviceActivity($transferQuery);

        $transferQuery->whereHas('device', function ($deviceQuery) use ($request) {
            $this->applyInventoryFilters($deviceQuery, $request);
        });

        $recentMovements = $recentMovements->merge(
            $transferQuery
                ->latest('transfer_date')
                ->limit(20)
                ->get()
                ->map(function ($transfer) {
                    return [
                        'date' => Carbon::parse($transfer->transfer_date),
                        'type' => 'Transferred',
                        'description' => 'Warehouse transfer completed',
                        'device' => $transfer->device,
                        'product_name' => null,
                        'location' => ($transfer->fromWarehouse?->name ?? 'Unknown')
                            . ' → '
                            . ($transfer->toWarehouse?->name ?? 'Unknown'),
                        'details' => 'Approved warehouse transfer',
                    ];
                })
        );

        // Approved stock adjustments
        $adjustmentQuery = StockAdjustment::with([
            'device.product',
            'product',
            'warehouse',
        ])
            ->where('approval_status', 'approved');

        if ($inventoryScope->hasActiveScope()) {
            $scopedProductQuery = $inventoryScope->applyToProducts(
                Product::query()
            );

            $scopedProductIds = $scopedProductQuery->select('id');

            $adjustmentQuery->where(function ($adjustmentScopeQuery) use ($scopedProductIds) {
                $adjustmentScopeQuery
                    ->whereIn('product_id', $scopedProductIds)
                    ->orWhereHas('device.product', function ($productQuery) use ($scopedProductIds) {
                        $productQuery->whereIn('products.id', $scopedProductIds);
                    });
            });
        }

        // Local filters for device-linked adjustments
        if (
            $request->filled('search') ||
            $request->filled('brand') ||
            $request->filled('model_name') ||
            $request->filled('device_type') ||
            $request->filled('status') ||
            $request->filled('condition')
        ) {
            $adjustmentQuery->whereHas('device', function ($deviceQuery) use ($request) {
                $this->applyInventoryFilters($deviceQuery, $request);
            });
        }

        $recentMovements = $recentMovements->merge(
            $adjustmentQuery
                ->latest('adjustment_date')
                ->limit(20)
                ->get()
                ->map(function ($adjustment) {
                    $device = $adjustment->device;

                    $productName = $device?->product
                        ? trim(
                            ($device->product->brand ?? '') . ' '
                                . ($device->product->model_name ?? '')
                        )
                        : ($adjustment->product
                            ? trim(
                                ($adjustment->product->brand ?? '') . ' '
                                    . ($adjustment->product->model_name ?? '')
                            )
                            : 'Device');

                    return [
                        'date' => Carbon::parse($adjustment->adjustment_date),
                        'type' => $adjustment->adjustment_type === 'increase'
                            ? 'Stock Increased'
                            : 'Stock Decreased',
                        'description' => $adjustment->reason,
                        'device' => $device,
                        'product_name' => $productName,
                        'location' => $adjustment->warehouse?->name ?? 'Warehouse',
                        'details' => 'Approved stock adjustment',
                    ];
                })
        );

        $recentMovements = $recentMovements
            ->sortByDesc(function ($movement) {
                return $movement['date']->timestamp;
            })
            ->take(10)
            ->values();

        return view('inventory.index', compact(
            'devices',
            'totalDevices',
            'inStock',
            'inUse',
            'faulty',
            'newDevices',
            'oldDevices',
            'brandBreakdown',
            'modelBreakdown',
            'typeBreakdown',
            'statusBreakdown',
            'warehouseBreakdown',
            'organizations',
            'brands',
            'modelOptions',
            'deviceTypes',
            'recentMovements'
        ));
    }

    /**
     * Display model-wise breakdown or individual devices.
     */
    public function details(
        Request $request,
        InventoryScopeService $inventoryScope,
        string $category,
        ?string $value = null
    ) {
        $query = Device::query()->with([
            'product',
            'warehouse',
            'usageInfos' => function ($usageQuery) {
                $usageQuery
                    ->with('organization')
                    ->orderByDesc('issue_date')
                    ->orderByDesc('id');
            },
        ]);

        $inventoryScope->applyToDevices($query);

        // Apply Search Inventory filters
        $this->applyInventoryFilters($query, $request, false);

        $title = 'Inventory Devices';

        switch ($category) {
            case 'total':
                $title = 'All Devices';
                break;

            case 'status':
                $allowedStatuses = [
                    'in_stock',
                    'in_use',
                    'faulty',
                    'written_off',
                    'wasted',
                ];

                abort_unless(
                    in_array($value, $allowedStatuses, true),
                    404
                );

                $query->where('status', $value);
                $title = Str::headline($value) . ' Devices';
                break;

            case 'condition':
                abort_unless(
                    in_array($value, ['new', 'old'], true),
                    404
                );

                $query->where('condition', $value);
                $title = Str::headline($value) . ' Devices';
                break;

            case 'brand':
                if ($value === 'Unknown') {
                    $query->whereHas('product', function ($productQuery) {
                        $productQuery
                            ->whereNull('brand')
                            ->orWhere('brand', '');
                    });
                } else {
                    $query->whereHas('product', function ($productQuery) use ($value) {
                        $productQuery->where('brand', $value);
                    });
                }

                $title = $value . ' Devices';
                break;

            case 'model':
                $productQuery = Product::query()->whereKey($value);

                $inventoryScope->applyToProducts($productQuery);

                $product = $productQuery->firstOrFail();

                $query->where('product_id', $product->id);

                $title = ($product->brand ? $product->brand . ' - ' : '')
                    . $product->model_name . ' Devices';
                break;

            case 'type':
                if ($value === 'Unknown') {
                    $query->whereHas('product', function ($productQuery) {
                        $productQuery
                            ->whereNull('type')
                            ->orWhere('type', '');
                    });
                } else {
                    $query->whereHas('product', function ($productQuery) use ($value) {
                        $productQuery->where('type', $value);
                    });
                }

                $title = $value . ' Devices';
                break;

            case 'warehouse':
                if ($value === 'not-assigned') {
                    $query->whereNull('current_warehouse_id');
                    $title = 'Devices Not Assigned to Warehouse';
                } else {
                    $warehouse = Warehouse::findOrFail($value);

                    $query->where(
                        'current_warehouse_id',
                        $warehouse->id
                    );

                    $title = $warehouse->name . ' Devices';
                }
                break;

            default:
                abort(404);
        }

        // New and Old counts
        $newCount = (clone $query)
            ->where('condition', 'new')
            ->count();

        $oldCount = (clone $query)
            ->where('condition', 'old')
            ->count();

        $conditionFilter = $request->query('condition');

        abort_if(
            $conditionFilter !== null &&
                !in_array($conditionFilter, ['new', 'old'], true),
            404
        );

        if ($conditionFilter !== null) {
            $query->where('condition', $conditionFilter);
            $title = ucfirst($conditionFilter) . ' ' . $title;
        }

        $showModelBreakdown = (
            !in_array($category, ['model', 'condition'], true) &&
            $conditionFilter === null
        );

        $showConditionFilters = (
            $category !== 'condition' &&
            $conditionFilter === null
        );

        // Model-wise quantity
        $modelBreakdown = collect();

        if ($showModelBreakdown) {
            $modelBreakdown = (clone $query)
                ->join(
                    'products',
                    'devices.product_id',
                    '=',
                    'products.id'
                )
                ->selectRaw("
                    products.id AS product_id,
                    products.brand AS brand,
                    products.model_name AS model_name,
                    products.type AS device_type,
                    COUNT(devices.id) AS total
                ")
                ->groupBy(
                    'products.id',
                    'products.brand',
                    'products.model_name',
                    'products.type'
                )
                ->orderBy('products.brand')
                ->orderBy('products.model_name')
                ->get();
        }

        // Individual device list
        $devices = collect();

        if (!$showModelBreakdown) {
            $devices = $query
                ->latest()
                ->get();
        }

        // Keep Search Inventory filters available to the view
        $inventoryFilters = $request->only([
            'search',
            'brand',
            'model_name',
            'device_type',
            'status',
            'condition',
        ]);

        return view('inventory.details', compact(
            'devices',
            'modelBreakdown',
            'title',
            'category',
            'value',
            'newCount',
            'oldCount',
            'conditionFilter',
            'showConditionFilters',
            'showModelBreakdown',
            'inventoryFilters'
        ));
    }

    /**
     * Display active devices assigned to an organization.
     */
    public function organizationUsage(
        Request $request,
        Organization $organization,
        InventoryScopeService $inventoryScope
    ) {
        $usageQuery = UsageInfo::with([
            'device.product',
            'organization',
        ])
            ->where('organization_id', $organization->id)
            ->whereNull('return_date')
            ->whereHas('device', function ($deviceQuery) use (
                $inventoryScope,
                $request
            ) {
                $deviceQuery->where('status', 'in_use');

                $inventoryScope->applyToDevices($deviceQuery);

                $this->applyInventoryFilters(
                    $deviceQuery,
                    $request
                );
            });

        $usageInfos = $usageQuery
            ->latest()
            ->get();

        $inventoryFilters = $request->only([
            'search',
            'brand',
            'model_name',
            'device_type',
            'status',
            'condition',
        ]);

        return view('inventory.organization-usage', compact(
            'organization',
            'usageInfos',
            'inventoryFilters'
        ));
    }

    /**
     * Apply Search Inventory filters to a Device query.
     */
    private function applyInventoryFilters(
        $query,
        Request $request,
        bool $includeCondition = true
    ) {
        // Search filter
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $normalizedStatus = Str::snake($search);

            $query->where(function ($searchQuery) use ($search, $normalizedStatus) {
                $searchQuery
                    ->where('serial_number', 'like', '%' . $search . '%')
                    ->orWhere('mac_address', 'like', '%' . $search . '%')
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery
                            ->where('brand', 'like', '%' . $search . '%')
                            ->orWhere('model_name', 'like', '%' . $search . '%')
                            ->orWhere('type', 'like', '%' . $search . '%');
                    })
                    ->orWhere('status', 'like', '%' . $search . '%')
                    ->orWhere('status', $normalizedStatus)
                    ->orWhereHas('warehouse', function ($warehouseQuery) use ($search) {
                        $warehouseQuery->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('usageInfos.organization', function ($organizationQuery) use ($search) {
                        $organizationQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        // Brand filter
        if ($request->filled('brand')) {
            $query->whereHas('product', function ($productQuery) use ($request) {
                $productQuery->where('brand', 'like', '%' . $request->brand . '%');
            });
        }

        // Model filter
        if ($request->filled('model_name')) {
            $query->whereHas('product', function ($productQuery) use ($request) {
                $productQuery->where('model_name', 'like', '%' . $request->model_name . '%');
            });
        }

        // Device type filter
        if ($request->filled('device_type')) {
            $query->whereHas('product', function ($productQuery) use ($request) {
                $productQuery->where('type', $request->device_type);
            });
        }

        // Status filter
        $allowedStatuses = [
            'in_stock',
            'in_use',
            'faulty',
            'written_off',
            'wasted',
        ];

        if (
            $request->filled('status') &&
            in_array($request->status, $allowedStatuses, true)
        ) {
            $query->where('status', $request->status);
        }

        // Condition filter
        if (
            $includeCondition &&
            $request->filled('condition') &&
            in_array($request->condition, ['new', 'old'], true)
        ) {
            $query->where('condition', $request->condition);
        }

        return $query;
    }
}
