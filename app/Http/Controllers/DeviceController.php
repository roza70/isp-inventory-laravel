<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

use App\Models\Device;
use App\Models\DeviceBatch;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Organization;

use App\Services\StockService;
use App\Services\ImageStorageService;
use App\Services\InventoryScopeService;

class DeviceController extends Controller
{
    // Display individual devices with search and filters
    public function index(
        Request $request,
        StockService $stockService,
        InventoryScopeService $inventoryScope
    ) {
        // Apply shared parent scope to the device list.
        $query = Device::with(['product', 'warehouse']);

        $inventoryScope->applyToDevices($query);

        // Search by product model name
        if ($request->filled('model_name')) {
            $query->whereHas('product', function ($productQuery) use ($request) {
                $productQuery->where(
                    'model_name',
                    'like',
                    '%' . $request->model_name . '%'
                );
            });
        }

        // Local brand filter
        if ($request->filled('brand')) {
            $query->whereHas('product', function ($productQuery) use ($request) {
                $productQuery->where('brand', $request->brand);
            });
        }

        // Search by serial number
        if ($request->filled('serial_number')) {
            $query->where(
                'serial_number',
                'like',
                '%' . $request->serial_number . '%'
            );
        }

        // Search by MAC address
        if ($request->filled('mac_address')) {
            $query->where(
                'mac_address',
                'like',
                '%' . $request->mac_address . '%'
            );
        }

        // Filter by device status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by condition
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // Filter by warehouse
        if ($request->filled('warehouse_id')) {
            $query->where('current_warehouse_id', $request->warehouse_id);
        }

        // Filter by organization
        if ($request->filled('organization_id')) {
            $query->whereHas('usageInfos', function ($usageQuery) use ($request) {
                $usageQuery->where('organization_id', $request->organization_id);
            });
        }

        // Filter by device type
        if ($request->filled('device_type')) {
            $query->whereHas('product', function ($productQuery) use ($request) {
                $productQuery->where('type', $request->device_type);
            });
        }

        $devices = $query->latest()->get();

        // Apply shared scope to device summary calculations.
        $summaryQuery = function () use ($inventoryScope) {
            $query = Device::query();

            $inventoryScope->applyToDevices($query);

            return $query;
        };

        $totalDevices = $summaryQuery()->count();

        $inStock = $summaryQuery()
            ->where('status', 'in_stock')
            ->count();

        $inUse = $summaryQuery()
            ->where('status', 'in_use')
            ->count();

        $faulty = $summaryQuery()
            ->where('status', 'faulty')
            ->count();

        $newDevices = $summaryQuery()
            ->where('condition', 'new')
            ->count();

        $oldDevices = $summaryQuery()
            ->where('condition', 'old')
            ->count();

        // Available stock summary respects shared scope.
        $stockSummary = $stockService->getAvailableStockSummary(
            null,
            null,
            $inventoryScope
        );

        // Current shared scope values.
        $sharedScope = $inventoryScope->current();

        // All products for dependent shared scope dropdowns.
        $scopeProducts = Product::select(
            'id',
            'model_name',
            'brand',
            'type'
        )
            ->orderBy('model_name')
            ->get();

        // All brands remain available so the user can change the scope.
        $brands = Product::whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        // Product options depend on the selected shared brand.
        $productOptionsQuery = Product::query();

        if (filled($sharedScope['scope_brand'] ?? null)) {
            $productOptionsQuery->where(
                'brand',
                $sharedScope['scope_brand']
            );
        }

        $products = $productOptionsQuery
            ->orderBy('model_name')
            ->get();

        // Device type options depend on selected brand and product.
        $deviceTypeOptionsQuery = Product::query();

        if (filled($sharedScope['scope_brand'] ?? null)) {
            $deviceTypeOptionsQuery->where(
                'brand',
                $sharedScope['scope_brand']
            );
        }

        if (filled($sharedScope['scope_product_id'] ?? null)) {
            $deviceTypeOptionsQuery->where(
                'id',
                $sharedScope['scope_product_id']
            );
        }

        $deviceTypes = $deviceTypeOptionsQuery
            ->whereNotNull('type')
            ->where('type', '!=', '')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        $organizations = Organization::orderBy('name')->get();

        $warehouses = Warehouse::orderBy('name')->get();

        return view('devices.index', compact(
            'devices',
            'totalDevices',
            'inStock',
            'inUse',
            'faulty',
            'newDevices',
            'oldDevices',
            'stockSummary',
            'products',
            'organizations',
            'warehouses',
            'deviceTypes',
            'brands',
            'sharedScope',
            'scopeProducts'
        ));
    }

    // Show the new batch receiving form
    public function create()
    {
        $products = Product::orderBy('model_name')->get();

        $warehouses = Warehouse::orderBy('name')->get();

        $organizations = Organization::orderBy('name')->get();

        $deviceTypes = Product::whereNotNull('type')
            ->where('type', '!=', '')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('devices.create', compact(
            'products',
            'warehouses',
            'organizations',
            'deviceTypes'
        ));
    }

    // Save one batch and create its individual device records
    public function store(Request $request)
    {
        // Default quantity to 1 when left empty.
        if (!$request->filled('quantity')) {
            $request->merge(['quantity' => 1]);
        }

        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'device_type' => [
                'required',
                'string',
                'max:255',
            ],

            'condition' => [
                'required',
                Rule::in(['new', 'old']),
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:500',
            ],

            'received_from' => [
                'nullable',
                'string',
                'max:255',
            ],

            'organization_id' => [
                'nullable',
                'integer',
                'exists:organizations,id',
            ],

            'contact_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            'warehouse_id' => [
                'nullable',
                'integer',
                'exists:warehouses,id',
            ],

            'received_date' => [
                'required',
                'date',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],

            'devices' => [
                'required',
                'array',
                'size:' . $request->input('quantity'),
            ],

            'devices.*.serial_number' => [
                'nullable',
                'string',
                'max:255',
                'distinct:ignore_case',
                'unique:devices,serial_number',
            ],

            'devices.*.mac_address' => [
                'nullable',
                'string',
                'max:255',
                'distinct:ignore_case',
                'unique:devices,mac_address',
            ],
        ], [
            'devices.size' => 'The number of device identification rows must match the quantity.',
            'devices.*.serial_number.distinct' => 'Duplicate Serial Numbers are not allowed in the same batch.',
            'devices.*.mac_address.distinct' => 'Duplicate MAC Addresses are not allowed in the same batch.',
            'devices.*.serial_number.unique' => 'This Serial Number already exists.',
            'devices.*.mac_address.unique' => 'This MAC Address already exists.',
        ]);

        // Ensure selected Device Type matches selected Product.
        $product = Product::findOrFail($validated['product_id']);

        if ($product->type !== $validated['device_type']) {
            throw ValidationException::withMessages([
                'device_type' => 'The selected Device Type does not match the selected Product Model.',
            ]);
        }

        // Every device must have at least one identifier.
        foreach ($validated['devices'] as $index => $deviceData) {
            $serial = trim((string) ($deviceData['serial_number'] ?? ''));
            $mac = trim((string) ($deviceData['mac_address'] ?? ''));

            if ($serial === '' && $mac === '') {
                throw ValidationException::withMessages([
                    "devices.{$index}.serial_number" =>
                    'Device ' . ($index + 1) . ' must have a Serial Number or MAC Address.',
                ]);
            }
        }

        // Save batch and all individual devices together.
        DB::transaction(function () use ($validated) {

            $batch = DeviceBatch::create([
                'product_id' => $validated['product_id'],
                'condition' => $validated['condition'],
                'quantity' => $validated['quantity'],
                'received_from' => $validated['received_from'] ?? null,
                'organization_id' => $validated['organization_id'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
                'warehouse_id' => $validated['warehouse_id'] ?? null,
                'received_date' => $validated['received_date'],
                'remarks' => $validated['remarks'] ?? null,
            ]);

            foreach ($validated['devices'] as $deviceData) {

                $serialNumber = isset($deviceData['serial_number'])
                    && trim($deviceData['serial_number']) !== ''
                    ? trim($deviceData['serial_number'])
                    : null;

                $macAddress = isset($deviceData['mac_address'])
                    && trim($deviceData['mac_address']) !== ''
                    ? trim($deviceData['mac_address'])
                    : null;

                // Recheck identifiers before creating each record.
                if (
                    ($serialNumber && Device::where('serial_number', $serialNumber)->exists()) ||
                    ($macAddress && Device::where('mac_address', $macAddress)->exists())
                ) {
                    throw ValidationException::withMessages([
                        'devices' => 'A Serial Number or MAC Address already exists. Please check the device entries.',
                    ]);
                }

                $batch->devices()->create([
                    'product_id' => $validated['product_id'],
                    'serial_number' => $serialNumber,
                    'mac_address' => $macAddress,
                    'condition' => $validated['condition'],
                    'current_warehouse_id' => $validated['warehouse_id'] ?? null,
                ]);
            }
        });

        return redirect()->route('devices.index')
            ->with(
                'success',
                $validated['quantity'] . ' devices received successfully.'
            );
    }

    // Display a specific device with complete available lifecycle records
    public function show(string $id)
    {
        $device = Device::with([
            // Basic device information
            'product',
            'warehouse',

            // Initial batch receiving information
            'deviceBatch.organization',
            'deviceBatch.warehouse',

            // Organization issue and return history
            'usageInfos.organization',
            'usageInfos.fromWarehouse',
            'usageInfos.returnWarehouse',

            // Router transaction history
            'routerTransactions.organization',
            'routerTransactions.usageInfo',

            // Warehouse movement history
            'warehouseTransfers.fromWarehouse',
            'warehouseTransfers.toWarehouse',
            'warehouseTransfers.approver',

            // Fault and repair history
            'faultyDevices',

            // Stock adjustment history
            'stockAdjustments.warehouse',
            'stockAdjustments.approver',

            // Wastage history
            'wastages',

            // Legacy stock receipt history
            'stockReceipts.warehouse',
        ])->findOrFail($id);

        return view('devices.show', [
            'device' => $device,
        ]);
    }

    // Show device edit form
    public function edit(string $id)
    {
        $device = Device::findOrFail($id);

        $products = Product::all();
        $warehouses = Warehouse::all();

        return view('devices.edit', [
            'device' => $device,
            'products' => $products,
            'warehouses' => $warehouses,
        ]);
    }

    // Update an existing device
    public function update(
        Request $request,
        string $id,
        ImageStorageService $imageStorage
    ) {
        $device = Device::findOrFail($id);

        $validatedData = $request->validate([
            'product_id' => 'required|exists:products,id',

            'serial_number' => [
                'nullable',
                'required_without:mac_address',
                'string',
                'max:255',
                Rule::unique('devices', 'serial_number')
                    ->ignore($device->id),
            ],

            'mac_address' => [
                'nullable',
                'required_without:serial_number',
                'string',
                'max:255',
                Rule::unique('devices', 'mac_address')
                    ->ignore($device->id),
            ],

            'condition' => 'required|in:new,old',

            'current_warehouse_id' => 'nullable|exists:warehouses,id',
            'remarks' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $oldImage = $device->image_path;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('devices', 'cloudinary');

            $validatedData['image_path'] = $newImage;
        } elseif ($request->boolean('remove_image')) {
            $validatedData['image_path'] = null;
        }

        unset($validatedData['image']);

        // Preserve the existing status.
        // Status changes must go through the relevant inventory workflow.
        if ($device->status !== 'in_stock') {
            $validatedData['current_warehouse_id'] = null;
        }

        $device->update($validatedData);

        if (
            $oldImage &&
            ($request->hasFile('image') || $request->boolean('remove_image'))
        ) {
            $imageStorage->delete($oldImage);
        }

        return redirect()->route('devices.index')
            ->with('success', 'Device updated successfully!');
    }

    // Delete a device safely
    public function destroy(
        string $id,
        ImageStorageService $imageStorage
    ) {
        $device = Device::findOrFail($id);

        $hasHistory =
            $device->usageInfos()->exists() ||
            $device->faultyDevices()->exists() ||
            $device->warehouseTransfers()->exists() ||
            $device->stockAdjustments()->exists() ||
            $device->stockReceipts()->exists() ||
            $device->routerTransactions()->exists() ||
            $device->wastages()->exists();

        if ($hasHistory) {
            return redirect()->route('devices.index')
                ->with(
                    'error',
                    'This device cannot be deleted because it has related inventory history.'
                );
        }

        $oldImage = $device->image_path;

        try {
            $device->delete();

            if ($oldImage) {
                $imageStorage->delete($oldImage);
            }
        } catch (QueryException $exception) {
            return redirect()->route('devices.index')
                ->with(
                    'error',
                    'This device cannot be deleted because it is referenced by another record.'
                );
        }

        return redirect()->route('devices.index')
            ->with('success', 'Device deleted successfully!');
    }
}
