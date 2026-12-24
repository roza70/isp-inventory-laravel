<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Organization;
use App\Models\Device;
use App\Models\UsageInfo;
use App\Models\RouterTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouterTransactionTest extends TestCase
{
    use RefreshDatabase;

    private function createInventory(string $status = 'in_use'): array
    {
        $this->actingAs(User::factory()->create());

        $product = Product::create([
            'model_name' => 'Archer C6',
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);

        $warehouse = Warehouse::create([
            'name' => 'Main Warehouse',
            'location' => 'Dhaka',
            'remarks' => 'Test warehouse',
        ]);

        $organization = Organization::create([
            'name' => 'Test Organization',
            'address' => 'Dhaka',
            'phone' => '01700000000',
            'remarks' => 'Test organization',
        ]);

        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'ROUTER-TEST-001',
            'mac_address' => null,
            'condition' => 'new',
            'status' => $status,
            'current_warehouse_id' => $status === 'in_stock'
                ? $warehouse->id
                : null,
            'remarks' => 'Test device',
        ]);

        return compact('product', 'warehouse', 'organization', 'device');
    }

    private function createActiveUsage(Device $device, Organization $organization): UsageInfo
    {
        return UsageInfo::create([
            'device_id' => $device->id,
            'organization_id' => $organization->id,
            'issue_date' => '2026-11-20',
            'return_date' => null,
            'remarks' => 'Active assignment',
        ]);
    }

    // 1. Valid active assignment can create a router transaction.
    public function test_active_assigned_device_can_create_router_transaction(): void
    {
        $data = $this->createInventory();

        $this->createActiveUsage(
            $data['device'],
            $data['organization']
        );

        $response = $this->post(route('router-transactions.store'), [
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'delivery_date' => '2026-11-24',
            'remarks' => 'Router delivered',
        ]);

        $response->assertRedirect(route('router-transactions.index'));

        $this->assertDatabaseHas('router_transactions', [
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'delivery_date' => '2026-11-24',
            'status' => 'delivered',
            'remarks' => 'Router delivered',
        ]);
    }

    // 2. In-stock device cannot create a router transaction.
    public function test_in_stock_device_cannot_create_router_transaction(): void
    {
        $data = $this->createInventory('in_stock');

        $response = $this->post(route('router-transactions.store'), [
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'delivery_date' => '2026-11-24',
        ]);

        $response->assertNotFound();

        $this->assertDatabaseCount('router_transactions', 0);
    }

    // 3. Device assigned to a different organization is rejected.
    public function test_device_assigned_to_another_organization_is_rejected(): void
    {
        $data = $this->createInventory();

        $otherOrganization = Organization::create([
            'name' => 'Another Organization',
            'address' => 'Chattogram',
            'phone' => '01800000000',
            'remarks' => 'Other test organization',
        ]);

        $this->createActiveUsage(
            $data['device'],
            $data['organization']
        );

        $response = $this->post(route('router-transactions.store'), [
            'device_id' => $data['device']->id,
            'organization_id' => $otherOrganization->id,
            'delivery_date' => '2026-11-24',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('organization_id');

        $this->assertDatabaseCount('router_transactions', 0);
    }

    // 4. Returned usage cannot create a router transaction.
    public function test_returned_usage_cannot_create_router_transaction(): void
    {
        $data = $this->createInventory();

        UsageInfo::create([
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'issue_date' => '2026-11-10',
            'return_date' => '2026-11-20',
            'remarks' => 'Device returned',
        ]);

        $response = $this->post(route('router-transactions.store'), [
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'delivery_date' => '2026-11-24',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('organization_id');

        $this->assertDatabaseCount('router_transactions', 0);
    }

    // 5. Nonexistent device is rejected.
    public function test_nonexistent_device_is_rejected(): void
    {
        $data = $this->createInventory();

        $response = $this->post(route('router-transactions.store'), [
            'device_id' => 999999,
            'organization_id' => $data['organization']->id,
            'delivery_date' => '2026-11-24',
        ]);

        $response->assertSessionHasErrors('device_id');

        $this->assertDatabaseCount('router_transactions', 0);
    }

    // 6. Invalid delivery date is rejected.
    public function test_invalid_delivery_date_is_rejected(): void
    {
        $data = $this->createInventory();

        $this->createActiveUsage(
            $data['device'],
            $data['organization']
        );

        $response = $this->post(route('router-transactions.store'), [
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'delivery_date' => 'not-a-date',
        ]);

        $response->assertSessionHasErrors('delivery_date');

        $this->assertDatabaseCount('router_transactions', 0);
    }

    // 7. Missing required fields are rejected.
    public function test_required_router_transaction_fields_are_validated(): void
    {
        $data = $this->createInventory();

        $response = $this->post(route('router-transactions.store'), []);

        $response->assertSessionHasErrors([
            'device_id',
            'organization_id',
            'delivery_date',
        ]);

        $this->assertDatabaseCount('router_transactions', 0);
    }

    // 8. Duplicate transaction for the same assignment is rejected.
    public function test_duplicate_router_transaction_for_same_assignment_is_rejected(): void
    {
        $data = $this->createInventory();

        $usageInfo = $this->createActiveUsage(
            $data['device'],
            $data['organization']
        );

        RouterTransaction::create([
            'device_id' => $data['device']->id,
            'usage_info_id' => $usageInfo->id,
            'organization_id' => $data['organization']->id,
            'delivery_date' => '2026-11-24',
            'status' => 'delivered',
            'remarks' => 'First transaction',
        ]);

        $response = $this->post(route('router-transactions.store'), [
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'delivery_date' => '2026-11-25',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('device_id');

        $this->assertDatabaseCount('router_transactions', 1);
    }
}
