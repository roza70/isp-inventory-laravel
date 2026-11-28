<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Wastage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WastageTest extends TestCase
{
    use RefreshDatabase;

    private function createInventory(string $status = 'in_stock'): array
    {
        $product = Product::create([
            'model_name' => 'Archer C6',
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);

        $warehouse = Warehouse::create([
            'name' => 'Main Warehouse',
            'location' => 'Dhaka',
            'remarks' => null,
        ]);

        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'WASTAGE-SN-001',
            'condition' => 'new',
            'status' => $status,
            'current_warehouse_id' => $warehouse->id,
        ]);

        return [$device, $warehouse];
    }

    public function test_user_can_register_in_stock_device_as_wasted(): void
    {
        $user = User::factory()->create();

        [$device, $warehouse] = $this->createInventory();

        $response = $this->actingAs($user)->post(
            route('wastages.store'),
            [
                'device_id' => $device->id,
                'wastage_date' => '2026-11-24',
                'reason' => 'Device physically damaged',
                'remarks' => 'Beyond repair',
            ]
        );

        $response->assertRedirect(route('wastages.index'));

        // Wastage history must be created.
        $this->assertDatabaseHas('wastages', [
            'device_id' => $device->id,
            'wastage_date' => '2026-11-24',
            'reason' => 'Device physically damaged',
            'remarks' => 'Beyond repair',
        ]);

        // Device must be removed from available stock.
        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'wasted',
            'current_warehouse_id' => null,
        ]);

        // Exactly one wastage record.
        $this->assertDatabaseCount('wastages', 1);
    }

    public function test_in_use_device_cannot_be_registered_as_wasted(): void
    {
        $user = User::factory()->create();

        [$device, $warehouse] = $this->createInventory('in_use');

        $response = $this->actingAs($user)->post(
            route('wastages.store'),
            [
                'device_id' => $device->id,
                'wastage_date' => '2026-11-24',
                'reason' => 'Device damaged',
                'remarks' => null,
            ]
        );

        $response->assertSessionHasErrors('device_id');

        // No wastage record should be created.
        $this->assertDatabaseCount('wastages', 0);

        // Device status must remain unchanged.
        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'in_use',
            'current_warehouse_id' => $warehouse->id,
        ]);
    }

    public function test_device_cannot_be_registered_as_wasted_twice(): void
    {
        $user = User::factory()->create();

        [$device] = $this->createInventory();

        // First wastage registration.
        $this->actingAs($user)->post(
            route('wastages.store'),
            [
                'device_id' => $device->id,
                'wastage_date' => '2026-11-24',
                'reason' => 'Damaged',
                'remarks' => null,
            ]
        )->assertRedirect(route('wastages.index'));

        // Try registering the same device again.
        $response = $this->actingAs($user)->post(
            route('wastages.store'),
            [
                'device_id' => $device->id,
                'wastage_date' => '2026-11-24',
                'reason' => 'Damaged again',
                'remarks' => null,
            ]
        );

        $response->assertSessionHasErrors('device_id');

        // Only the first record should exist.
        $this->assertDatabaseCount('wastages', 1);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'wasted',
            'current_warehouse_id' => null,
        ]);
    }

    public function test_nonexistent_device_id_is_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(
            route('wastages.store'),
            [
                'device_id' => 999999,
                'wastage_date' => '2026-11-24',
                'reason' => 'Damaged',
                'remarks' => null,
            ]
        );

        $response->assertSessionHasErrors('device_id');

        $this->assertDatabaseCount('wastages', 0);
    }

    public function test_wastage_date_and_reason_are_required(): void
    {
        $user = User::factory()->create();

        [$device] = $this->createInventory();

        $response = $this->actingAs($user)->post(
            route('wastages.store'),
            [
                'device_id' => $device->id,
                'wastage_date' => null,
                'reason' => null,
                'remarks' => null,
            ]
        );

        $response->assertSessionHasErrors([
            'wastage_date',
            'reason',
        ]);

        $this->assertDatabaseCount('wastages', 0);

$this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'in_stock',
        ]);
    }
}
