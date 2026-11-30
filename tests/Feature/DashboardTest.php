<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Organization;
use App\Models\Product;
use App\Models\StockAdjustment;
use App\Models\StockReceipt;
use App\Models\UsageInfo;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseTransfer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_staff_dashboard_keeps_operational_actions_but_hides_wastage_creation(): void
    {
        $staff = User::factory()->unverified()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)->get('/dashboard');

        $response->assertOk()
            ->assertSee(route('stock-receipts.create'))
            ->assertSee(route('usage-infos.create'))
            ->assertSee(route('wastages.index'))
            ->assertDontSee(route('wastages.create'));
    }

    public function test_unverified_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->unverified()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/dashboard')->assertOk();
    }

    public function test_authenticated_user_can_see_inventory_totals(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'model_name' => 'TP-Link Router',
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);

        // Create 3 available devices
        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DASH-SN-001',
            'condition' => 'new',
            'status' => 'in_stock',
        ]);

        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DASH-SN-002',
            'condition' => 'old',
            'status' => 'in_stock',
        ]);

        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DASH-SN-003',
            'condition' => 'new',
            'status' => 'in_stock',
        ]);

        // Create 2 devices in use
        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DASH-SN-004',
            'condition' => 'new',
            'status' => 'in_use',
        ]);

        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DASH-SN-005',
            'condition' => 'old',
            'status' => 'in_use',
        ]);

        // Create 1 faulty device
        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DASH-SN-006',
            'condition' => 'old',
            'status' => 'faulty',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();

        $response->assertViewHas('inStockCount', 3);
        $response->assertViewHas('inUseCount', 2);
        $response->assertViewHas('faultyCount', 1);
    }

    public function test_dashboard_includes_warehouse_stock_and_actual_monthly_usage_dates(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'model_name' => 'Analytics Router',
            'brand' => 'NetworkCo',
            'type' => 'Router',
        ]);
        $warehouse = Warehouse::create(['name' => 'Central Warehouse']);
        $organization = Organization::create(['name' => 'North Office']);

        foreach (['ANALYTICS-SN-001', 'ANALYTICS-SN-002'] as $serialNumber) {
            Device::create([
                'product_id' => $product->id,
                'serial_number' => $serialNumber,
                'condition' => 'new',
                'status' => 'in_stock',
                'current_warehouse_id' => $warehouse->id,
            ]);
        }

        $returnedDevice = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'ANALYTICS-SN-003',
            'condition' => 'new',
            'status' => 'in_use',
        ]);
        $activeDevice = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'ANALYTICS-SN-004',
            'condition' => 'new',
            'status' => 'in_use',
        ]);

        UsageInfo::create([
            'device_id' => $returnedDevice->id,
            'organization_id' => $organization->id,
            'issue_date' => '2026-01-14',
            'return_date' => '2026-02-02',
        ]);
        UsageInfo::create([
            'device_id' => $activeDevice->id,
            'organization_id' => $organization->id,
            'issue_date' => '2026-04-03',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('stockByWarehouse', function ($stockByWarehouse) use ($warehouse) {
            return $stockByWarehouse->contains(fn ($row) =>
                $row->name === $warehouse->name && (int) $row->stock_count === 2
            );
        });
        $response->assertViewHas('monthlyUsageTrend', function ($trend) {
            return $trend->all() === [
                ['month' => 'Jan 2026', 'issued' => 1, 'returned' => 0],
                ['month' => 'Feb 2026', 'issued' => 0, 'returned' => 1],
                ['month' => 'Mar 2026', 'issued' => 0, 'returned' => 0],
                ['month' => 'Apr 2026', 'issued' => 1, 'returned' => 0],
            ];
        });
    }

    public function test_dashboard_separates_demo_groups_and_each_device_status(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'model_name' => 'Dashboard Demo Router',
            'brand' => 'NetworkCo',
            'type' => 'Router',
        ]);
        $warehouseA = Warehouse::create(['name' => 'Dashboard Warehouse A']);
        $warehouseB = Warehouse::create(['name' => 'Dashboard Warehouse B']);

        $referenceDevice = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DEMO-SN-REF-001',
            'condition' => 'old',
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouseA->id,
        ]);

        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DEMO-SN-WORKFLOW-WRITEOFF-001',
            'condition' => 'old',
            'status' => 'written_off',
        ]);

        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DEMO-SN-WORKFLOW-WASTAGE-001',
            'condition' => 'new',
            'status' => 'wasted',
        ]);

        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DASH-UNCLASSIFIED-001',
            'condition' => 'old',
            'status' => 'faulty',
        ]);

        StockReceipt::create([
            'device_id' => $referenceDevice->id,
            'warehouse_id' => $warehouseA->id,
            'received_date' => '2026-05-01',
        ]);

        WarehouseTransfer::create([
            'device_id' => $referenceDevice->id,
            'from_warehouse_id' => $warehouseA->id,
            'to_warehouse_id' => $warehouseB->id,
            'transfer_date' => '2026-05-02',
            'approval_status' => 'pending',
        ]);

        StockAdjustment::create([
            'device_id' => null,
            'product_id' => $product->id,
            'serial_number' => 'DEMO-SN-ADJUST-PENDING-001',
            'condition' => 'old',
            'current_warehouse_id' => $warehouseA->id,
            'adjustment_type' => 'increase',
            'adjustment_date' => '2026-05-03',
            'reason' => 'Dashboard pending approval test.',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertViewHas('totalDevicesCount', 4)
            ->assertViewHas('referenceInventoryCount', 1)
            ->assertViewHas('workflowOnlyCount', 2)
            ->assertViewHas('unclassifiedDeviceCount', 1)
            ->assertViewHas('inStockCount', 1)
            ->assertViewHas('faultyCount', 1)
            ->assertViewHas('writtenOffCount', 1)
            ->assertViewHas('wastedCount', 1)
            ->assertViewHas('pendingWarehouseTransfersCount', 1)
            ->assertViewHas('pendingStockAdjustmentsCount', 1)
            ->assertViewHas('recentActivities', function ($activities) {
                return $activities->pluck('activity')->contains('Stock received')
                    && $activities->pluck('activity')->contains('Warehouse transfer')
                    && $activities->pluck('activity')->contains('Stock adjustment');
            });
    }
}
