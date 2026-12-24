<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Organization;
use App\Models\Product;
use App\Models\RouterTransaction;
use App\Models\User;
use App\Models\UsageInfo;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsageInfoTest extends TestCase
{
    use RefreshDatabase;

    private function createInventoryData(): array
    {
        $product = Product::create([
            'model_name' => 'USAGE-TEST-ROUTER',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $organization = Organization::create([
            'name' => 'Usage Test Branch',
            'address' => 'Dhaka',
        ]);

        $warehouse = Warehouse::create([
            'name' => 'Usage Test Warehouse',
            'location' => 'Dhaka',
        ]);

        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'USAGE-TEST-001',
            'condition' => 'new',
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);

        return compact(
            'product',
            'organization',
            'warehouse',
            'device'
        );
    }

    private function issueDevice(array $data): UsageInfo
    {
        $this->post(route('usage-infos.store'), [
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'received_by' => 'Test Receiver',
            'received_by_designation' => 'Network Engineer',
            'received_by_contact' => '01700000000',
            'issue_date' => '2026-11-24',
            'remarks' => 'Issued for testing',
        ])->assertRedirect(route('usage-infos.index'));

        $usageInfo = UsageInfo::where(
            'device_id',
            $data['device']->id
        )->latest('id')->firstOrFail();

        $this->post(
            route('usage-infos.approve-issue', $usageInfo->id)
        )->assertRedirect(route('usage-infos.index'));

        $this->post(
            route('usage-infos.confirm-handover', $usageInfo->id)
        )->assertRedirect(route('usage-infos.index'));

        return $usageInfo->fresh();
    }

    private function returnDevice(
        UsageInfo $usageInfo,
        Warehouse $warehouse
    ): void {
        $this->put(
            route('usage-infos.return', $usageInfo->id),
            [
                'warehouse_id' => $warehouse->id,
            ]
        )->assertRedirect(route('usage-infos.index'));

        $this->post(
            route('usage-infos.approve-return', $usageInfo->id)
        )->assertRedirect(route('usage-infos.index'));

        $this->post(
            route('usage-infos.confirm-received', $usageInfo->id)
        )->assertRedirect(route('usage-infos.index'));
    }

    public function test_user_can_issue_an_in_stock_device(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $data = $this->createInventoryData();

        $this->actingAs($user);

        $this->post(route('usage-infos.store'), [
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'received_by' => 'Test Receiver',
            'received_by_designation' => 'Network Engineer',
            'received_by_contact' => '01700000000',
            'issue_date' => '2026-11-24',
            'remarks' => 'Issued for testing',
        ])->assertRedirect(route('usage-infos.index'));

        $usageInfo = UsageInfo::where(
            'device_id',
            $data['device']->id
        )->firstOrFail();

        $this->assertDatabaseHas('usage_infos', [
            'id' => $usageInfo->id,
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'received_by' => 'Test Receiver',
            'issue_approval_status' => 'pending',
            'actual_issued_at' => null,
            'return_date' => null,
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $data['device']->id,
            'status' => 'in_stock',
            'current_warehouse_id' => $data['warehouse']->id,
        ]);

        $this->post(
            route('usage-infos.approve-issue', $usageInfo->id)
        )->assertRedirect(route('usage-infos.index'));

        $this->assertDatabaseHas('usage_infos', [
            'id' => $usageInfo->id,
            'issue_approval_status' => 'approved',
            'issue_approved_by' => $user->id,
            'actual_issued_at' => null,
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $data['device']->id,
            'status' => 'in_stock',
        ]);

        $this->post(
            route('usage-infos.confirm-handover', $usageInfo->id)
        )->assertRedirect(route('usage-infos.index'));

        $this->assertNotNull(
            $usageInfo->fresh()->actual_issued_at
        );

        $this->assertDatabaseHas('devices', [
            'id' => $data['device']->id,
            'status' => 'in_use',
            'current_warehouse_id' => null,
        ]);
    }

    public function test_user_cannot_issue_a_device_that_is_not_in_stock(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $data = $this->createInventoryData();

        $data['device']->update([
            'status' => 'in_use',
            'current_warehouse_id' => null,
        ]);

        $this->actingAs($user)
            ->post(route('usage-infos.store'), [
                'device_id' => $data['device']->id,
                'organization_id' => $data['organization']->id,
                'received_by' => 'Test Receiver',
                'issue_date' => '2026-11-24',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('device_id');

        $this->assertDatabaseCount('usage_infos', 0);
    }

    public function test_user_can_return_an_issued_device_to_a_warehouse(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $data = $this->createInventoryData();

        $this->actingAs($user);

        $usageInfo = $this->issueDevice($data);

        $this->put(
            route('usage-infos.return', $usageInfo->id),
            [
                'warehouse_id' => $data['warehouse']->id,
            ]
        )->assertRedirect(route('usage-infos.index'));

        $this->assertDatabaseHas('usage_infos', [
            'id' => $usageInfo->id,
            'return_approval_status' => 'pending',
            'requested_return_warehouse_id' => $data['warehouse']->id,
            'return_date' => null,
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $data['device']->id,
            'status' => 'in_use',
            'current_warehouse_id' => null,
        ]);

        $this->post(
            route('usage-infos.approve-return', $usageInfo->id)
        )->assertRedirect(route('usage-infos.index'));

        $this->assertDatabaseHas('usage_infos', [
            'id' => $usageInfo->id,
            'return_approval_status' => 'approved',
            'return_approved_by' => $user->id,
            'return_date' => null,
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $data['device']->id,
            'status' => 'in_use',
        ]);

        $this->post(
            route('usage-infos.confirm-received', $usageInfo->id)
        )->assertRedirect(route('usage-infos.index'));

        $usageInfo->refresh();

        $this->assertNotNull($usageInfo->actual_returned_at);
        $this->assertNotNull($usageInfo->return_date);

        $this->assertDatabaseHas('usage_infos', [
            'id' => $usageInfo->id,
            'return_warehouse_id' => $data['warehouse']->id,
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $data['device']->id,
            'status' => 'in_stock',
            'current_warehouse_id' => $data['warehouse']->id,
        ]);
    }

    public function test_user_cannot_return_the_same_device_twice(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $data = $this->createInventoryData();

        $this->actingAs($user);

        $usageInfo = $this->issueDevice($data);

        $this->returnDevice(
            $usageInfo,
            $data['warehouse']
        );

        $this->assertNotNull(
            $usageInfo->fresh()->actual_returned_at
        );

        $this->put(
            route('usage-infos.return', $usageInfo->id),
            [
                'warehouse_id' => $data['warehouse']->id,
            ]
        )->assertStatus(422);

        $this->assertDatabaseHas('devices', [
            'id' => $data['device']->id,
            'status' => 'in_stock',
            'current_warehouse_id' => $data['warehouse']->id,
        ]);
    }

    public function test_returning_device_updates_linked_router_transaction_status(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $data = $this->createInventoryData();

        $this->actingAs($user);

        $usageInfo = $this->issueDevice($data);

        $routerTransaction = RouterTransaction::create([
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'usage_info_id' => $usageInfo->id,
            'delivery_date' => '2026-11-24',
            'status' => 'delivered',
            'remarks' => 'Router delivered',
        ]);

        $this->returnDevice(
            $usageInfo,
            $data['warehouse']
        );

        $this->assertDatabaseHas('router_transactions', [
            'id' => $routerTransaction->id,
            'usage_info_id' => $usageInfo->id,
            'status' => 'returned',
        ]);

        $this->assertNotNull(
            $usageInfo->fresh()->actual_returned_at
        );

        $this->assertDatabaseHas('devices', [
            'id' => $data['device']->id,
            'status' => 'in_stock',
            'current_warehouse_id' => $data['warehouse']->id,
        ]);
    }

    public function test_reissuing_device_does_not_change_previous_router_transaction(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $data = $this->createInventoryData();

        $this->actingAs($user);

        // First issue
        $firstUsage = $this->issueDevice($data);

        // First router transaction
        $this->post(route('router-transactions.store'), [
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'delivery_date' => '2026-11-24',
        ])->assertRedirect(route('router-transactions.index'));

        $firstTransaction = RouterTransaction::where(
            'usage_info_id',
            $firstUsage->id
        )->firstOrFail();

        // Return first assignment
        $this->returnDevice(
            $firstUsage,
            $data['warehouse']
        );

        $this->assertDatabaseHas('router_transactions', [
            'id' => $firstTransaction->id,
            'usage_info_id' => $firstUsage->id,
            'status' => 'returned',
        ]);

        // Second issue
        $secondUsage = $this->issueDevice($data);

        $this->assertNotEquals(
            $firstUsage->id,
            $secondUsage->id
        );

        // Second router transaction
        $this->post(route('router-transactions.store'), [
            'device_id' => $data['device']->id,
            'organization_id' => $data['organization']->id,
            'delivery_date' => '2026-11-25',
        ])->assertRedirect(route('router-transactions.index'));

        $secondTransaction = RouterTransaction::where(
            'usage_info_id',
            $secondUsage->id
        )->firstOrFail();

        $this->assertDatabaseHas('router_transactions', [
            'id' => $firstTransaction->id,
            'usage_info_id' => $firstUsage->id,
            'status' => 'returned',
        ]);

        $this->assertDatabaseHas('router_transactions', [
            'id' => $secondTransaction->id,
            'usage_info_id' => $secondUsage->id,
            'status' => 'delivered',
        ]);

        // Return second assignment
        $this->returnDevice(
            $secondUsage,
            $data['warehouse']
        );

        $this->assertDatabaseHas('router_transactions', [
            'id' => $firstTransaction->id,
            'usage_info_id' => $firstUsage->id,
            'status' => 'returned',
        ]);

        $this->assertDatabaseHas('router_transactions', [
            'id' => $secondTransaction->id,
            'usage_info_id' => $secondUsage->id,
            'status' => 'returned',
        ]);
    }
}
