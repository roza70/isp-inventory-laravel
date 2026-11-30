<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Product;
use App\Models\StockAdjustment;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockAdjustmentApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_cannot_submit_an_increase_without_a_warehouse(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $product = Product::create([
            'model_name' => 'STAFF-REQUEST-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $response = $this->actingAs($staff)->from(route('stock-adjustments.create'))->post(route('stock-adjustments.store'), [
            'adjustment_type' => 'increase',
            'product_id' => $product->id,
            'serial_number' => 'STAFF-REQUEST-001',
            'condition' => 'new',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'Staff inventory request',
        ]);

        $response->assertRedirect(route('stock-adjustments.create'));
        $response->assertSessionHasErrors('current_warehouse_id');
        $this->assertDatabaseMissing('stock_adjustments', [
            'serial_number' => 'STAFF-REQUEST-001',
        ]);
        $this->assertDatabaseCount('devices', 0);
    }

    public function test_staff_can_submit_an_increase_with_a_warehouse(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $product = Product::create([
            'model_name' => 'STAFF-VALID-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);
        $warehouse = Warehouse::create([
            'name' => 'Staff Request Warehouse',
            'location' => 'Dhaka',
        ]);

        $response = $this->actingAs($staff)->post(route('stock-adjustments.store'), [
            'adjustment_type' => 'increase',
            'product_id' => $product->id,
            'serial_number' => 'STAFF-VALID-001',
            'condition' => 'new',
            'current_warehouse_id' => $warehouse->id,
            'adjustment_date' => now()->toDateString(),
            'reason' => 'Staff inventory request',
        ]);

        $response->assertRedirect(route('stock-adjustments.index'));
        $this->assertDatabaseHas('stock_adjustments', [
            'product_id' => $product->id,
            'serial_number' => 'STAFF-VALID-001',
            'current_warehouse_id' => $warehouse->id,
            'adjustment_type' => 'increase',
            'approval_status' => 'pending',
        ]);
        $this->assertDatabaseCount('devices', 0);
    }

    public function test_admin_can_approve_increase_stock_adjustment(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $product = Product::create([
            'model_name' => 'APPROVAL-TEST-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $warehouse = Warehouse::create([
            'name' => 'Approval Test Warehouse',
            'location' => 'Dhaka',
        ]);

        $adjustment = StockAdjustment::create([
            'device_id' => null,
            'product_id' => $product->id,
            'serial_number' => 'APPROVAL-TEST-001',
            'mac_address' => null,
            'condition' => 'new',
            'current_warehouse_id' => $warehouse->id,
            'adjustment_type' => 'increase',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'New router received',
            'remarks' => 'Approval test',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(
            route('stock-adjustments.approve', $adjustment),
            ['approval_remarks' => 'Approved by admin']
        );

        $response->assertRedirect(route('stock-adjustments.index'));

        $response->assertSessionHas(
            'success',
            'Stock adjustment approved successfully!'
        );

        $this->assertDatabaseHas('devices', [
            'product_id' => $product->id,
            'serial_number' => 'APPROVAL-TEST-001',
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);

        $adjustment->refresh();

        $this->assertSame('approved', $adjustment->approval_status);
        $this->assertSame($admin->id, $adjustment->approved_by);
        $this->assertNotNull($adjustment->approved_at);
        $this->assertNotNull($adjustment->device_id);
        $this->assertSame(
            'Approved by admin',
            $adjustment->approval_remarks
        );
    }

    public function test_admin_cannot_approve_legacy_increase_without_a_warehouse(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::create([
            'model_name' => 'LEGACY-NULL-WAREHOUSE-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);
        $adjustment = StockAdjustment::create([
            'device_id' => null,
            'product_id' => $product->id,
            'serial_number' => 'LEGACY-NULL-WAREHOUSE-001',
            'condition' => 'new',
            'current_warehouse_id' => null,
            'adjustment_type' => 'increase',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'Legacy pending increase',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->from(route('stock-adjustments.index'))->post(
            route('stock-adjustments.approve', $adjustment),
            ['approval_remarks' => 'Approve legacy request']
        );

        $response->assertRedirect(route('stock-adjustments.index'));
        $response->assertSessionHasErrors('current_warehouse_id');
        $this->assertDatabaseHas('stock_adjustments', [
            'id' => $adjustment->id,
            'approval_status' => 'pending',
            'device_id' => null,
        ]);
        $this->assertDatabaseMissing('devices', [
            'serial_number' => 'LEGACY-NULL-WAREHOUSE-001',
        ]);
    }

    public function test_admin_can_approve_decrease_stock_adjustment(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $product = Product::create([
            'model_name' => 'DECREASE-TEST-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DECREASE-TEST-001',
            'mac_address' => null,
            'condition' => 'new',
            'status' => 'in_stock',
            'current_warehouse_id' => null,
            'remarks' => 'Decrease approval test',
        ]);

        $adjustment = StockAdjustment::create([
            'device_id' => $device->id,
            'product_id' => null,
            'adjustment_type' => 'decrease',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'Device written off',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(
            route('stock-adjustments.approve', $adjustment),
            ['approval_remarks' => 'Approved for write-off']
        );

        $response->assertRedirect(route('stock-adjustments.index'));

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'written_off',
        ]);

        $adjustment->refresh();

        $this->assertSame('approved', $adjustment->approval_status);
        $this->assertSame($admin->id, $adjustment->approved_by);
        $this->assertNotNull($adjustment->approved_at);
    }

    public function test_duplicate_pending_decrease_requests_for_a_device_are_prevented(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $product = Product::create([
            'model_name' => 'DUPLICATE-DECREASE-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);
        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DUPLICATE-DECREASE-001',
            'condition' => 'new',
            'status' => 'in_stock',
        ]);
        $payload = [
            'adjustment_type' => 'decrease',
            'device_id' => $device->id,
            'adjustment_date' => now()->toDateString(),
            'reason' => 'Duplicate decrease test',
        ];

        $this->actingAs($staff)->post(route('stock-adjustments.store'), $payload)
            ->assertRedirect(route('stock-adjustments.index'));
        $this->from(route('stock-adjustments.create'))
            ->post(route('stock-adjustments.store'), $payload)
            ->assertRedirect(route('stock-adjustments.create'))
            ->assertSessionHasErrors('device_id');

        $this->assertDatabaseCount('stock_adjustments', 1);
        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'in_stock',
        ]);
    }

    public function test_decrease_can_be_submitted_again_after_previous_request_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $product = Product::create([
            'model_name' => 'REJECTED-DECREASE-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);
        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'REJECTED-DECREASE-001',
            'condition' => 'new',
            'status' => 'in_stock',
        ]);
        $first = StockAdjustment::create([
            'device_id' => $device->id,
            'adjustment_type' => 'decrease',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'First decrease request',
            'approval_status' => 'pending',
        ]);

        $this->actingAs($admin)->post(route('stock-adjustments.reject', $first), [
            'approval_remarks' => 'Request rejected',
        ])->assertRedirect(route('stock-adjustments.index'));

        $this->actingAs($staff)->post(route('stock-adjustments.store'), [
            'adjustment_type' => 'decrease',
            'device_id' => $device->id,
            'adjustment_date' => now()->toDateString(),
            'reason' => 'Resubmitted after rejection',
        ])->assertRedirect(route('stock-adjustments.index'));

        $this->assertDatabaseCount('stock_adjustments', 2);
        $this->assertDatabaseHas('stock_adjustments', [
            'id' => $first->id,
            'approval_status' => 'rejected',
        ]);
        $this->assertDatabaseHas('stock_adjustments', [
            'device_id' => $device->id,
            'adjustment_type' => 'decrease',
            'approval_status' => 'pending',
            'reason' => 'Resubmitted after rejection',
        ]);
    }

    public function test_staff_cannot_approve_stock_adjustment(): void
    {
        $staff = User::factory()->create();

        $product = Product::create([
            'model_name' => 'STAFF-TEST-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $adjustment = StockAdjustment::create([
            'device_id' => null,
            'product_id' => $product->id,
            'serial_number' => 'STAFF-TEST-001',
            'mac_address' => null,
            'condition' => 'new',
            'current_warehouse_id' => null,
            'adjustment_type' => 'increase',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'New router received',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($staff)->post(
            route('stock-adjustments.approve', $adjustment),
            ['approval_remarks' => 'Trying to approve']
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('stock_adjustments', [
            'id' => $adjustment->id,
            'approval_status' => 'pending',
        ]);

        $this->assertDatabaseMissing('devices', [
            'serial_number' => 'STAFF-TEST-001',
        ]);
    }

    public function test_admin_cannot_approve_same_adjustment_twice(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $product = Product::create([
            'model_name' => 'DUPLICATE-TEST-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $warehouse = Warehouse::create([
            'name' => 'Duplicate Approval Warehouse',
            'location' => 'Dhaka',
        ]);

        $adjustment = StockAdjustment::create([
            'device_id' => null,
            'product_id' => $product->id,
            'serial_number' => 'DUPLICATE-TEST-001',
            'mac_address' => null,
            'condition' => 'new',
            'current_warehouse_id' => $warehouse->id,
            'adjustment_type' => 'increase',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'New router received',
            'approval_status' => 'pending',
        ]);

        $firstResponse = $this->actingAs($admin)->post(
            route('stock-adjustments.approve', $adjustment),
            ['approval_remarks' => 'First approval']
        );

        $firstResponse->assertRedirect(route('stock-adjustments.index'));

        $secondResponse = $this->from(
            route('stock-adjustments.index')
        )->post(
            route('stock-adjustments.approve', $adjustment),
            ['approval_remarks' => 'Second approval attempt']
        );

        $secondResponse->assertRedirect(route('stock-adjustments.index'));
        $secondResponse->assertSessionHasErrors('approval_status');

        $this->assertSame(
            1,
            Device::where(
                'serial_number',
                'DUPLICATE-TEST-001'
            )->count()
        );

        $adjustment->refresh();

        $this->assertSame('approved', $adjustment->approval_status);
        $this->assertSame(
            'First approval',
            $adjustment->approval_remarks
        );
    }

    public function test_admin_can_reject_stock_adjustment(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $product = Product::create([
            'model_name' => 'REJECT-TEST-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $adjustment = StockAdjustment::create([
            'device_id' => null,
            'product_id' => $product->id,
            'serial_number' => 'REJECT-TEST-001',
            'mac_address' => null,
            'condition' => 'new',
            'current_warehouse_id' => null,
            'adjustment_type' => 'increase',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'New router received',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(
            route('stock-adjustments.reject', $adjustment),
            ['approval_remarks' => 'Rejected by admin']
        );

        $response->assertRedirect(route('stock-adjustments.index'));

        $adjustment->refresh();

        $this->assertSame('rejected', $adjustment->approval_status);
        $this->assertSame($admin->id, $adjustment->approved_by);
        $this->assertNotNull($adjustment->approved_at);
        $this->assertSame(
            'Rejected by admin',
            $adjustment->approval_remarks
        );

        $this->assertDatabaseMissing('devices', [
            'serial_number' => 'REJECT-TEST-001',
        ]);
    }

    public function test_staff_cannot_reject_stock_adjustment(): void
    {
        $staff = User::factory()->create();

        $product = Product::create([
            'model_name' => 'STAFF-REJECT-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $adjustment = StockAdjustment::create([
            'device_id' => null,
            'product_id' => $product->id,
            'serial_number' => 'STAFF-REJECT-001',
            'mac_address' => null,
            'condition' => 'new',
            'current_warehouse_id' => null,
            'adjustment_type' => 'increase',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'New router received',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($staff)->post(
            route('stock-adjustments.reject', $adjustment),
            ['approval_remarks' => 'Trying to reject']
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('stock_adjustments', [
            'id' => $adjustment->id,
            'approval_status' => 'pending',
        ]);
    }

    public function test_admin_cannot_reject_same_adjustment_twice(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $product = Product::create([
            'model_name' => 'DUPLICATE-REJECT-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $adjustment = StockAdjustment::create([
            'device_id' => null,
            'product_id' => $product->id,
            'serial_number' => 'DUPLICATE-REJECT-001',
            'mac_address' => null,
            'condition' => 'new',
            'current_warehouse_id' => null,
            'adjustment_type' => 'increase',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'New router received',
            'approval_status' => 'pending',
        ]);

        $firstResponse = $this->actingAs($admin)->post(
            route('stock-adjustments.reject', $adjustment),
            ['approval_remarks' => 'First rejection']
        );

        $firstResponse->assertRedirect(route('stock-adjustments.index'));

        $secondResponse = $this->from(
            route('stock-adjustments.index')
        )->post(
            route('stock-adjustments.reject', $adjustment),
            ['approval_remarks' => 'Second rejection attempt']
        );

        $secondResponse->assertRedirect(route('stock-adjustments.index'));
        $secondResponse->assertSessionHasErrors('approval_status');

        $adjustment->refresh();

        $this->assertSame('rejected', $adjustment->approval_status);
        $this->assertSame(
            'First rejection',
            $adjustment->approval_remarks
        );
    }

    public function test_approved_decrease_adjustment_clears_device_warehouse(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $product = Product::create([
            'model_name' => 'WAREHOUSE-CLEAR-TEST',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $warehouse = Warehouse::create([
            'name' => 'Adjustment Test Warehouse',
            'location' => 'Dhaka',
        ]);

        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'WAREHOUSE-CLEAR-001',
            'condition' => 'new',
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);

        $adjustment = StockAdjustment::create([
            'device_id' => $device->id,
            'adjustment_type' => 'decrease',
            'adjustment_date' => now()->toDateString(),
            'reason' => 'Device written off',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(
            route('stock-adjustments.approve', $adjustment),
            ['approval_remarks' => 'Approved']
        );

        $response->assertRedirect(route('stock-adjustments.index'));

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'written_off',
            'current_warehouse_id' => null,
        ]);
    }
}
