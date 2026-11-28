<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseTransfer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarehouseTransferTest extends TestCase
{
    use RefreshDatabase;

    private function createInventory(): array
    {
        $product = Product::create([
            'model_name' => 'Archer C6',
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);

        $fromWarehouse = Warehouse::create([
            'name' => 'Dhaka Warehouse',
            'location' => 'Dhaka',
            'remarks' => null,
        ]);

        $toWarehouse = Warehouse::create([
            'name' => 'Chittagong Warehouse',
            'location' => 'Chittagong',
            'remarks' => null,
        ]);

        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'TRANSFER-SN-001',
            'condition' => 'new',
            'status' => 'in_stock',
            'current_warehouse_id' => $fromWarehouse->id,
        ]);

        return [$device, $fromWarehouse, $toWarehouse];
    }

    public function test_user_can_submit_a_warehouse_transfer_request(): void
    {
        $user = User::factory()->create();

        [$device, $fromWarehouse, $toWarehouse] = $this->createInventory();

        $response = $this->actingAs($user)->post(
            route('warehouse-transfers.store'),
            [
                'device_id' => $device->id,
                'to_warehouse_id' => $toWarehouse->id,
                'transfer_date' => '2026-11-24',
                'remarks' => 'Transfer to Chittagong',
            ]
        );

        $response->assertRedirect(route('warehouse-transfers.index'));

        $this->assertDatabaseHas('warehouse_transfers', [
            'device_id' => $device->id,
            'from_warehouse_id' => $fromWarehouse->id,
            'to_warehouse_id' => $toWarehouse->id,
            'transfer_date' => '2026-11-24',
            'approval_status' => 'pending',
        ]);

        // Request submission must not move the device yet.
        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'current_warehouse_id' => $fromWarehouse->id,
        ]);
    }

    public function test_admin_can_approve_transfer_and_move_device(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        [$device, $fromWarehouse, $toWarehouse] = $this->createInventory();

        $transfer = WarehouseTransfer::create([
            'device_id' => $device->id,
            'from_warehouse_id' => $fromWarehouse->id,
            'to_warehouse_id' => $toWarehouse->id,
            'transfer_date' => '2026-11-24',
            'remarks' => 'Move device',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(
            route('warehouse-transfers.approve', $transfer),
            [
                'approval_remarks' => 'Approved by admin',
            ]
        );

        $response->assertRedirect(route('warehouse-transfers.index'));

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'current_warehouse_id' => $toWarehouse->id,
        ]);

        $this->assertDatabaseHas('warehouse_transfers', [
            'id' => $transfer->id,
            'approval_status' => 'approved',
            'approved_by' => $admin->id,
            'approval_remarks' => 'Approved by admin',
        ]);

        $this->assertNotNull(
            $transfer->fresh()->approved_at
        );
    }

    public function test_admin_can_reject_transfer_without_moving_device(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        [$device, $fromWarehouse, $toWarehouse] = $this->createInventory();

        $transfer = WarehouseTransfer::create([
            'device_id' => $device->id,
            'from_warehouse_id' => $fromWarehouse->id,
            'to_warehouse_id' => $toWarehouse->id,
            'transfer_date' => '2026-11-24',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(
            route('warehouse-transfers.reject', $transfer),
            [
                'approval_remarks' => 'Rejected by admin',
            ]
        );

        $response->assertRedirect(route('warehouse-transfers.index'));

        $this->assertDatabaseHas('warehouse_transfers', [
            'id' => $transfer->id,
            'approval_status' => 'rejected',
            'approved_by' => $admin->id,
            'approval_remarks' => 'Rejected by admin',
        ]);

        // Rejected transfer must leave device in its original warehouse.
        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'current_warehouse_id' => $fromWarehouse->id,
        ]);
    }

    public function test_transfer_to_same_warehouse_is_rejected(): void
    {
        $user = User::factory()->create();

        [$device, $fromWarehouse] = $this->createInventory();

        $response = $this->actingAs($user)->post(
            route('warehouse-transfers.store'),
            [
                'device_id' => $device->id,
                'to_warehouse_id' => $fromWarehouse->id,
                'transfer_date' => '2026-11-24',
                'remarks' => null,
            ]
        );

        $response->assertSessionHasErrors('to_warehouse_id');

        $this->assertDatabaseCount('warehouse_transfers', 0);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'current_warehouse_id' => $fromWarehouse->id,
        ]);
    }

    public function test_transfer_cannot_be_approved_twice(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        [$device, $fromWarehouse, $toWarehouse] = $this->createInventory();

        $transfer = WarehouseTransfer::create([
            'device_id' => $device->id,
            'from_warehouse_id' => $fromWarehouse->id,
            'to_warehouse_id' => $toWarehouse->id,
            'transfer_date' => '2026-11-24',
            'approval_status' => 'pending',
        ]);

        $this->actingAs($admin)->post(
            route('warehouse-transfers.approve', $transfer)
        )->assertRedirect(route('warehouse-transfers.index'));

        $response = $this->actingAs($admin)->post(
            route('warehouse-transfers.approve', $transfer)
        );

        $response->assertSessionHasErrors('transfer');

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'current_warehouse_id' => $toWarehouse->id,
        ]);
    }

    public function test_transfer_cannot_be_rejected_twice(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        [$device, $fromWarehouse, $toWarehouse] = $this->createInventory();

        $transfer = WarehouseTransfer::create([
            'device_id' => $device->id,
            'from_warehouse_id' => $fromWarehouse->id,
            'to_warehouse_id' => $toWarehouse->id,
            'transfer_date' => '2026-11-24',
            'approval_status' => 'pending',
        ]);

        $this->actingAs($admin)->post(
            route('warehouse-transfers.reject', $transfer)
        )->assertRedirect(route('warehouse-transfers.index'));

        $response = $this->actingAs($admin)->post(
            route('warehouse-transfers.reject', $transfer)
        );

        $response->assertSessionHasErrors('transfer');

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'current_warehouse_id' => $fromWarehouse->id,
        ]);
    }

    public function test_staff_cannot_approve_warehouse_transfer(): void
    {
        $staff = User::factory()->create([
            'role' => 'staff',
        ]);

        [$device, $fromWarehouse, $toWarehouse] = $this->createInventory();

        $transfer = WarehouseTransfer::create([
            'device_id' => $device->id,
            'from_warehouse_id' => $fromWarehouse->id,
            'to_warehouse_id' => $toWarehouse->id,
            'transfer_date' => '2026-11-24',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($staff)->post(
            route('warehouse-transfers.approve', $transfer)
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('warehouse_transfers', [
            'id' => $transfer->id,
            'approval_status' => 'pending',
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'current_warehouse_id' => $fromWarehouse->id,
        ]);
    }

    public function test_staff_cannot_reject_warehouse_transfer(): void
    {
        $staff = User::factory()->create([
            'role' => 'staff',
        ]);

        [$device, $fromWarehouse, $toWarehouse] = $this->createInventory();

        $transfer = WarehouseTransfer::create([
            'device_id' => $device->id,
            'from_warehouse_id' => $fromWarehouse->id,
            'to_warehouse_id' => $toWarehouse->id,
            'transfer_date' => '2026-11-24',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($staff)->post(
            route('warehouse-transfers.reject', $transfer)
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('warehouse_transfers', [
            'id' => $transfer->id,
            'approval_status' => 'pending',
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'current_warehouse_id' => $fromWarehouse->id,
        ]);
    }
}
