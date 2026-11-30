<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Device;
use App\Models\FaultyDevice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaultyDeviceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create fresh inventory data for each test.
     */
    private function createInventory(string $status = 'in_stock'): Device
    {
        $user = User::factory()->create();
        $this->actingAs($user);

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

        return Device::create([
            'product_id' => $product->id,
            'serial_number' => 'FAULTY-SN-001',
            'mac_address' => null,
            'condition' => 'new',
            'status' => $status,
            'current_warehouse_id' => $warehouse->id,
            'remarks' => 'Test device',
        ]);
    }

    /**
     * 1. In-stock device can be registered as faulty.
     */
    public function test_in_stock_device_can_be_registered_as_faulty(): void
    {
        $device = $this->createInventory();

        $response = $this->post(route('faulty-devices.store'), [
            'device_id' => $device->id,
            'fault_date' => '2026-11-24',
            'fault_description' => 'Router power problem',
            'remarks' => 'Power light is not working',
        ]);

        $response->assertRedirect(route('faulty-devices.index'));

        $this->assertDatabaseHas('faulty_devices', [
            'device_id' => $device->id,
            'fault_date' => '2026-11-24',
            'fault_description' => 'Router power problem',
            'resolution_status' => 'pending',
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'faulty',
            'current_warehouse_id' => null,
        ]);
    }

    /**
     * 2. In-use device cannot be registered as faulty.
     */
    public function test_in_use_device_cannot_be_registered_as_faulty(): void
    {
        $device = $this->createInventory('in_use');

        $response = $this->post(route('faulty-devices.store'), [
            'device_id' => $device->id,
            'fault_date' => '2026-11-24',
            'fault_description' => 'Router problem',
        ]);

        $response->assertSessionHasErrors('device_id');

        $this->assertDatabaseMissing('faulty_devices', [
            'device_id' => $device->id,
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'in_use',
        ]);
    }

    /**
     * 3. Duplicate faulty registration is rejected.
     */
    public function test_device_cannot_be_registered_as_faulty_twice(): void
    {
        $device = $this->createInventory();

        $data = [
            'device_id' => $device->id,
            'fault_date' => '2026-11-24',
            'fault_description' => 'Router problem',
        ];

        $this->post(route('faulty-devices.store'), $data)
            ->assertRedirect(route('faulty-devices.index'));

        $response = $this->post(route('faulty-devices.store'), $data);

        $response->assertSessionHasErrors('device_id');

        $this->assertDatabaseCount('faulty_devices', 1);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'faulty',
            'current_warehouse_id' => null,
        ]);
    }

    /**
     * 4. Repaired device returns to available stock.
     */
    public function test_repaired_device_returns_to_stock(): void
    {
        $device = $this->createInventory();

        $this->post(route('faulty-devices.store'), [
            'device_id' => $device->id,
            'fault_date' => '2026-11-24',
            'fault_description' => 'Router problem',
        ]);

        $faultyDevice = FaultyDevice::where('device_id', $device->id)
            ->firstOrFail();

        $warehouse = Warehouse::where('name', 'Main Warehouse')
            ->firstOrFail();

        $response = $this->put(
            route('faulty-devices.update', $faultyDevice),
            [
                'resolution_status' => 'repaired',
                'warehouse_id' => $warehouse->id,
                'remarks' => 'Router repaired successfully',
            ]
        );

        $response->assertRedirect(route('faulty-devices.index'));

        $this->assertDatabaseHas('faulty_devices', [
            'id' => $faultyDevice->id,
            'resolution_status' => 'repaired',
            'remarks' => 'Router repaired successfully',
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);
    }

    /**
     * 5. Written-off device is removed from stock.
     */
    public function test_written_off_device_is_removed_from_stock(): void
    {
        $device = $this->createInventory();

        $this->post(route('faulty-devices.store'), [
            'device_id' => $device->id,
            'fault_date' => '2026-11-24',
            'fault_description' => 'Router damaged beyond repair',
        ]);

        $faultyDevice = FaultyDevice::where('device_id', $device->id)
            ->firstOrFail();

        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $response = $this->put(
            route('faulty-devices.update', $faultyDevice),
            [
                'resolution_status' => 'written_off',
                'remarks' => 'Permanently damaged',
            ]
        );

        $response->assertRedirect(route('faulty-devices.index'));

        $this->assertDatabaseHas('faulty_devices', [
            'id' => $faultyDevice->id,
            'resolution_status' => 'written_off',
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'written_off',
            'current_warehouse_id' => null,
        ]);
    }

    public function test_staff_cannot_write_off_faulty_device(): void
    {
        $device = $this->createInventory();

        $this->post(route('faulty-devices.store'), [
            'device_id' => $device->id,
            'fault_date' => '2026-11-24',
            'fault_description' => 'Router damaged beyond repair',
        ])->assertRedirect(route('faulty-devices.index'));

        $faultyDevice = FaultyDevice::where('device_id', $device->id)->firstOrFail();

        $this->get(route('faulty-devices.edit', $faultyDevice))
            ->assertOk()
            ->assertSee('Repaired')
            ->assertDontSee('Written Off');

        $this->put(route('faulty-devices.update', $faultyDevice), [
            'resolution_status' => 'written_off',
            'remarks' => 'Staff write-off attempt',
        ])->assertForbidden();

        $this->assertDatabaseHas('faulty_devices', [
            'id' => $faultyDevice->id,
            'resolution_status' => 'pending',
        ]);
        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'faulty',
            'current_warehouse_id' => null,
        ]);
    }

    /**
     * 6. Closed faulty record cannot be updated again.
     */
    public function test_closed_faulty_record_cannot_be_updated_again(): void
    {
        $device = $this->createInventory();

        $this->post(route('faulty-devices.store'), [
            'device_id' => $device->id,
            'fault_date' => '2026-11-24',
            'fault_description' => 'Router problem',
        ]);

        $faultyDevice = FaultyDevice::where('device_id', $device->id)
            ->firstOrFail();

        $warehouse = Warehouse::where('name', 'Main Warehouse')
            ->firstOrFail();

        // First close the record as repaired.
        $this->put(route('faulty-devices.update', $faultyDevice), [
            'resolution_status' => 'repaired',
            'warehouse_id' => $warehouse->id,
        ])->assertRedirect(route('faulty-devices.index'));

        // Attempt to change the already-closed record.
        $response = $this->put(
            route('faulty-devices.update', $faultyDevice),
            [
                'resolution_status' => 'written_off',
                'remarks' => 'Attempted second resolution',
            ]
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('faulty_devices', [
            'id' => $faultyDevice->id,
            'resolution_status' => 'repaired',
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);
    }

    /**
     * 7. Invalid resolution status is rejected.
     */
    public function test_invalid_resolution_status_is_rejected(): void
    {
        $device = $this->createInventory();

        $this->post(route('faulty-devices.store'), [
            'device_id' => $device->id,
            'fault_date' => '2026-11-24',
            'fault_description' => 'Router problem',
        ]);

        $faultyDevice = FaultyDevice::where('device_id', $device->id)
            ->firstOrFail();

        $response = $this->put(
            route('faulty-devices.update', $faultyDevice),
            [
                'resolution_status' => 'invalid_status',
                'remarks' => 'Invalid test',
            ]
        );

        $response->assertSessionHasErrors('resolution_status');

        $this->assertDatabaseHas('faulty_devices', [
            'id' => $faultyDevice->id,
            'resolution_status' => 'pending',
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'status' => 'faulty',
            'current_warehouse_id' => null,
        ]);
    }

    /**
     * 8. Nonexistent device cannot be registered as faulty.
     */
    public function test_nonexistent_device_cannot_be_registered_as_faulty(): void
    {
        $this->createInventory();

        $response = $this->post(route('faulty-devices.store'), [
            'device_id' => 999999,
            'fault_date' => '2026-11-24',
            'fault_description' => 'Router problem',
        ]);

        $response->assertSessionHasErrors('device_id');

        $this->assertDatabaseCount('faulty_devices', 0);
    }
}
