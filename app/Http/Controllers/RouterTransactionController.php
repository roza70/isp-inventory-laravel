<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Organization;
use App\Models\RouterTransaction;
use App\Models\UsageInfo;
use App\Services\InventoryScopeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RouterTransactionController extends Controller
{
    // Show transaction form
    public function create(InventoryScopeService $inventoryScope)
    {
        $devicesQuery = Device::where('status', 'in_use')
            ->with('product');

        $inventoryScope->applyToDevices($devicesQuery);

        $devices = $devicesQuery->get();

        $organizations = Organization::all();

        // Get active assignments only for the selected inventory.
        $activeAssignmentsQuery = UsageInfo::whereNull('return_date')
            ->with('organization:id,name')
            ->orderBy('id');

        $inventoryScope->applyToDeviceActivity($activeAssignmentsQuery);

        $activeAssignments = $activeAssignmentsQuery
            ->get()
            ->keyBy('device_id')
            ->map(function ($usage) {
                return [
                    'organization_id' => $usage->organization_id,
                    'organization_name' => $usage->organization?->name,
                ];
            });

        return view('router_transactions.create', compact(
            'devices',
            'organizations',
            'activeAssignments'
        ));
    }

    // Save router transaction
    public function store(
        Request $request,
        InventoryScopeService $inventoryScope
    ) {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'organization_id' => 'required|exists:organizations,id',
            'delivery_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $inventoryScope) {

            $deviceQuery = Device::where('status', 'in_use');

            $inventoryScope->applyToDevices($deviceQuery);

            $device = $deviceQuery
                ->lockForUpdate()
                ->findOrFail($validated['device_id']);

            $activeUsage = UsageInfo::where('device_id', $device->id)
                ->where('organization_id', $validated['organization_id'])
                ->whereNull('return_date')
                ->lockForUpdate()
                ->first();

            if (!$activeUsage) {
                throw ValidationException::withMessages([
                    'organization_id' => 'This device is not assigned to the selected organization. Please select its currently assigned organization.',
                ]);
            }

            if (RouterTransaction::where('usage_info_id', $activeUsage->id)->exists()) {
                throw ValidationException::withMessages([
                    'device_id' => 'A router transaction already exists for this assignment.',
                ]);
            }

            RouterTransaction::create([
                'device_id' => $device->id,
                'usage_info_id' => $activeUsage->id,
                'organization_id' => $validated['organization_id'],
                'delivery_date' => $validated['delivery_date'],
                'status' => 'delivered',
                'remarks' => $validated['remarks'] ?? null,
            ]);
        });

        return redirect()->route('router-transactions.index')
            ->with('success', 'Router transaction recorded successfully!');
    }

    // Show router transaction history
    public function index(InventoryScopeService $inventoryScope)
    {
        $transactionQuery = RouterTransaction::with([
            'device.product',
            'organization'
        ]);

        $inventoryScope->applyToDeviceActivity($transactionQuery);

        $transactions = $transactionQuery->latest()->get();

        return view('router_transactions.index', compact('transactions'));
    }
}
