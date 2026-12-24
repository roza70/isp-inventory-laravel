<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Organization;
use App\Models\UsageInfo;
use App\Models\RouterTransaction;
use App\Models\Warehouse;
use App\Services\InventoryScopeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsageInfoController extends Controller
{
    public function create(InventoryScopeService $inventoryScope)
    {
        $devicesQuery = Device::where('status', 'in_stock')
            ->with(['product', 'warehouse']);

        $inventoryScope->applyToDevices($devicesQuery);

        $devices = $devicesQuery->get();
        $organizations = Organization::all();

        return view('usage_infos.create', compact(
            'devices',
            'organizations'
        ));
    }

    // Submit a new device issue request.
    public function store(
        Request $request,
        InventoryScopeService $inventoryScope
    ) {
        $validated = $request->validate([
            'device_id' => [
                'required',
                'exists:devices,id,status,in_stock',
            ],
            'organization_id' => 'required|exists:organizations,id',
            'received_by' => 'required|string|max:255',
            'received_by_designation' => 'nullable|string|max:255',
            'received_by_contact' => 'nullable|string|max:50',
            'issue_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $inventoryScope) {
            $deviceQuery = Device::where('status', 'in_stock');

            $inventoryScope->applyToDevices($deviceQuery);

            $device = $deviceQuery
                ->lockForUpdate()
                ->findOrFail($validated['device_id']);

            UsageInfo::create([
                'device_id' => $device->id,
                'organization_id' => $validated['organization_id'],
                'from_warehouse_id' => $device->current_warehouse_id,
                'received_by' => $validated['received_by'],
                'received_by_designation' => $validated['received_by_designation'] ?? null,
                'received_by_contact' => $validated['received_by_contact'] ?? null,
                'issue_date' => $validated['issue_date'],
                'remarks' => $validated['remarks'] ?? null,
                'issue_approval_status' => 'pending',
            ]);

            // Device remains in stock until physical handover.
        });

        return redirect()
            ->route('usage-infos.index')
            ->with('success', 'Device issue request submitted for Admin approval.');
    }

    public function index(InventoryScopeService $inventoryScope)
    {
        $usageQuery = UsageInfo::with([
            'device.product',
            'organization',
            'fromWarehouse',
            'returnWarehouse',
            'requestedReturnWarehouse',
            'issueApprover',
            'returnApprover',
        ]);

        $inventoryScope->applyToDeviceActivity($usageQuery);

        $usageInfos = $usageQuery->latest()->get();
        $warehouses = Warehouse::all();

        return view('usage_infos.index', compact(
            'usageInfos',
            'warehouses'
        ));
    }

    // Admin approves an issue request.
    public function approveIssue(Request $request, UsageInfo $usageInfo)
    {
        $validated = $request->validate([
            'approval_remarks' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($usageInfo, $validated) {
            $usage = UsageInfo::whereKey($usageInfo->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($usage->issue_approval_status !== 'pending') {
                abort(422, 'This issue request is not pending.');
            }

            $device = Device::whereKey($usage->device_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($device->status !== 'in_stock') {
                abort(422, 'This device is no longer available in stock.');
            }

            $usage->update([
                'issue_approval_status' => 'approved',
                'issue_approved_by' => auth()->id(),
                'issue_approved_at' => now(),
                'issue_approval_remarks' => $validated['approval_remarks'] ?? null,
            ]);

            // Approval does not mean physical handover.
            // Device remains in stock until Confirm Handover.
        });

        return redirect()
            ->route('usage-infos.index')
            ->with('success', 'Device issue request approved. Confirm physical handover when the device is handed over.');
    }

    // Admin rejects an issue request.
    public function rejectIssue(Request $request, UsageInfo $usageInfo)
    {
        $validated = $request->validate([
            'approval_remarks' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($usageInfo, $validated) {
            $usage = UsageInfo::whereKey($usageInfo->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($usage->issue_approval_status !== 'pending') {
                abort(422, 'This issue request is not pending.');
            }

            $usage->update([
                'issue_approval_status' => 'rejected',
                'issue_approved_by' => auth()->id(),
                'issue_approved_at' => now(),
                'issue_approval_remarks' => $validated['approval_remarks'] ?? null,
            ]);

            // Device remains in stock.
        });

        return redirect()
            ->route('usage-infos.index')
            ->with('success', 'Device issue request rejected.');
    }

    // Admin confirms actual physical handover.
    public function confirmHandover(UsageInfo $usageInfo)
    {
        DB::transaction(function () use ($usageInfo) {
            $usage = UsageInfo::whereKey($usageInfo->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($usage->issue_approval_status !== 'approved') {
                abort(422, 'Only approved issue requests can be handed over.');
            }

            if ($usage->actual_issued_at !== null) {
                abort(422, 'Physical handover has already been confirmed.');
            }

            if ($usage->return_date !== null) {
                abort(422, 'This usage record is already completed.');
            }

            $device = Device::whereKey($usage->device_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($device->status !== 'in_stock') {
                abort(422, 'Device is not available in stock for handover.');
            }

            $handoverTime = now();

            $usage->update([
                'actual_issued_at' => $handoverTime,
                'issue_date' => $handoverTime->toDateString(),
            ]);

            $device->update([
                'status' => 'in_use',
                'current_warehouse_id' => null,
            ]);
        });

        return redirect()
            ->route('usage-infos.index')
            ->with('success', 'Physical device handover confirmed successfully.');
    }

    // Submit a device return request.
    public function returnDevice(Request $request, UsageInfo $usageInfo)
    {
        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        DB::transaction(function () use ($usageInfo, $validated) {
            $usage = UsageInfo::whereKey($usageInfo->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($usage->issue_approval_status !== 'approved') {
                abort(422, 'Only approved issue records can be returned.');
            }

            if ($usage->return_date !== null) {
                abort(422, 'This device has already been returned.');
            }

            if ($usage->return_approval_status === 'pending') {
                abort(422, 'A return request is already pending.');
            }

            $device = Device::whereKey($usage->device_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($device->status !== 'in_use') {
                abort(422, 'Device is not currently in use.');
            }

            // Supports legacy records issued before handover timestamps.
            $usage->update([
                'return_approval_status' => 'pending',
                'requested_return_warehouse_id' => $validated['warehouse_id'],
                'return_approved_by' => null,
                'return_approved_at' => null,
                'return_approval_remarks' => null,
            ]);

            // Device remains in use until physical receipt is confirmed.
        });

        return redirect()
            ->route('usage-infos.index')
            ->with('success', 'Device return request submitted for Admin approval.');
    }

    // Admin approves a return request.
    public function approveReturn(Request $request, UsageInfo $usageInfo)
    {
        $validated = $request->validate([
            'approval_remarks' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($usageInfo, $validated) {
            $usage = UsageInfo::whereKey($usageInfo->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($usage->return_approval_status !== 'pending') {
                abort(422, 'This return request is not pending.');
            }

            if ($usage->return_date !== null) {
                abort(422, 'This device has already been returned.');
            }

            $warehouseId = $usage->requested_return_warehouse_id;

            if (!$warehouseId) {
                abort(422, 'Requested return warehouse was not found.');
            }

            $warehouse = Warehouse::find($warehouseId);

            if (!$warehouse) {
                abort(422, 'Requested return warehouse no longer exists.');
            }

            $device = Device::whereKey($usage->device_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($device->status !== 'in_use') {
                abort(422, 'Device is not currently in use.');
            }

            $usage->update([
                'return_approval_status' => 'approved',
                'return_approved_by' => auth()->id(),
                'return_approved_at' => now(),
                'return_approval_remarks' => $validated['approval_remarks'] ?? null,
            ]);

            // Approval does not mean physical receipt.
            // Device remains in use until Confirm Received.
        });

        return redirect()
            ->route('usage-infos.index')
            ->with('success', 'Device return request approved. Confirm receipt when the device physically arrives.');
    }

    // Admin confirms actual physical receipt of a returned device.
    public function confirmReceived(UsageInfo $usageInfo)
    {
        DB::transaction(function () use ($usageInfo) {
            $usage = UsageInfo::whereKey($usageInfo->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($usage->return_approval_status !== 'approved') {
                abort(422, 'Only approved return requests can be received.');
            }

            if ($usage->actual_returned_at !== null || $usage->return_date !== null) {
                abort(422, 'This device has already been received.');
            }

            $warehouseId = $usage->requested_return_warehouse_id;

            if (!$warehouseId) {
                abort(422, 'Requested return warehouse was not found.');
            }

            $warehouse = Warehouse::find($warehouseId);

            if (!$warehouse) {
                abort(422, 'Requested return warehouse no longer exists.');
            }

            $device = Device::whereKey($usage->device_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($device->status !== 'in_use') {
                abort(422, 'Device is not currently in use.');
            }

            $receiveTime = now();

            $usage->update([
                'actual_returned_at' => $receiveTime,
                'return_date' => $receiveTime->toDateString(),
                'return_warehouse_id' => $warehouseId,
            ]);

            $device->update([
                'status' => 'in_stock',
                'current_warehouse_id' => $warehouseId,
            ]);

            RouterTransaction::where('usage_info_id', $usage->id)
                ->where('status', 'delivered')
                ->lockForUpdate()
                ->get()
                ->each(function ($transaction) {
                    $transaction->update([
                        'status' => 'returned',
                    ]);
                });
        });

        return redirect()
            ->route('usage-infos.index')
            ->with('success', 'Physical device receipt confirmed. Device is now available in the selected warehouse.');
    }

    // Admin rejects a return request.
    public function rejectReturn(Request $request, UsageInfo $usageInfo)
    {
        $validated = $request->validate([
            'approval_remarks' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($usageInfo, $validated) {
            $usage = UsageInfo::whereKey($usageInfo->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($usage->return_approval_status !== 'pending') {
                abort(422, 'This return request is not pending.');
            }

            $usage->update([
                'return_approval_status' => 'rejected',
                'return_approved_by' => auth()->id(),
                'return_approved_at' => now(),
                'return_approval_remarks' => $validated['approval_remarks'] ?? null,
            ]);

            // Device remains in use.
        });

        return redirect()
            ->route('usage-infos.index')
            ->with('success', 'Device return request rejected.');
    }
}
