<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarehouseDeletionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A warehouse with assigned devices cannot be deleted.
     */
    public function test_warehouse_with_assigned_devices_cannot_be_deleted(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $product = Product::create([
            'model_name' => 'Warehouse Delete Router',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $warehouse = Warehouse::create([
            'name' => 'Protected Warehouse',
            'location' => 'Dhaka',
            'remarks' => null,
        ]);

        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'WAREHOUSE-DELETE-001',
            'condition' => 'new',
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);

        $response = $this->actingAs($user)->delete(
            route('warehouses.destroy', $warehouse)
        );

        $response->assertRedirect(route('warehouses.index'));

        $response->assertSessionHas(
            'error',
            'This warehouse cannot be deleted because devices are currently assigned to it.'
        );

        $this->assertDatabaseHas('warehouses', [
            'id' => $warehouse->id,
            'name' => 'Protected Warehouse',
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'serial_number' => 'WAREHOUSE-DELETE-001',
            'current_warehouse_id' => $warehouse->id,
        ]);
    }

    /**
     * A warehouse without assigned devices can be deleted.
     */
    public function test_warehouse_without_assigned_devices_can_be_deleted(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $warehouse = Warehouse::create([
            'name' => 'Empty Warehouse',
            'location' => 'Dhaka',
            'remarks' => null,
        ]);

        $response = $this->actingAs($user)->delete(
            route('warehouses.destroy', $warehouse)
        );

        $response->assertRedirect(route('warehouses.index'));

        $response->assertSessionHas(
            'success',
            'Warehouse deleted successfully!'
        );

        $this->assertDatabaseMissing('warehouses', [
            'id' => $warehouse->id,
        ]);
    }
}
