<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Organization;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function createMasterRecords(): array
    {
        $product = Product::create([
            'model_name' => 'Authorization Test Router',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);
        $organization = Organization::create(['name' => 'Authorization Test Organization']);
        $warehouse = Warehouse::create(['name' => 'Authorization Test Warehouse']);
        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'AUTHORIZATION-DEVICE-001',
            'condition' => 'new',
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);

        return [$product, $organization, $warehouse, $device];
    }

    public function test_staff_can_view_master_data_indexes_and_show_pages(): void
    {
        [$product, $organization, $warehouse, $device] = $this->createMasterRecords();
        $this->actingAs(User::factory()->create(['role' => 'staff']));

        $this->get(route('products.index'))->assertOk()
            ->assertDontSee(route('products.create'))
            ->assertDontSee(route('products.edit', $product))
            ->assertDontSee('Edit Product')
            ->assertDontSee('Delete Product');
        $this->get(route('products.show', $product))->assertOk()
            ->assertDontSee(route('products.edit', $product));
        $this->get(route('organizations.index'))->assertOk()
            ->assertDontSee(route('organizations.create'))
            ->assertDontSee(route('organizations.edit', $organization))
            ->assertDontSee('Edit Organization')
            ->assertDontSee('Delete Organization');
        $this->get(route('organizations.show', $organization))->assertOk()
            ->assertDontSee(route('organizations.edit', $organization));
        $this->get(route('warehouses.index'))->assertOk()
            ->assertDontSee(route('warehouses.create'))
            ->assertDontSee(route('warehouses.edit', $warehouse))
            ->assertDontSee('Edit')
            ->assertDontSee('Delete');
        $this->get(route('warehouses.show', $warehouse))->assertOk()
            ->assertDontSee(route('warehouses.edit', $warehouse));
        $this->get(route('devices.index'))->assertOk()
            ->assertDontSee(route('devices.create'))
            ->assertDontSee(route('devices.edit', $device))
            ->assertDontSee('action-edit')
            ->assertDontSee('action-delete');
        $this->get(route('devices.show', $device))->assertOk()
            ->assertDontSee(route('devices.edit', $device));

        foreach ([
            route('products.index'),
            route('products.show', $product),
            route('organizations.index'),
            route('organizations.show', $organization),
            route('warehouses.index'),
            route('warehouses.show', $warehouse),
            route('devices.index'),
            route('devices.show', $device),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_staff_cannot_access_master_data_forms_or_mutate_records(): void
    {
        [$product, $organization, $warehouse, $device] = $this->createMasterRecords();
        $staff = User::factory()->create(['role' => 'staff']);
        $this->actingAs($staff);

        foreach ([
            route('products.create'), route('products.edit', $product),
            route('organizations.create'), route('organizations.edit', $organization),
            route('warehouses.create'), route('warehouses.edit', $warehouse),
            route('devices.create'), route('devices.edit', $device),
        ] as $url) {
            $this->get($url)->assertForbidden();
        }

        $this->post(route('products.store'), [
            'model_name' => 'Unauthorized Product', 'brand' => 'Unauthorized Brand', 'type' => 'Router',
        ])->assertForbidden();
        $this->put(route('products.update', $product), [
            'model_name' => 'Changed Product', 'brand' => 'Test Brand', 'type' => 'Router',
        ])->assertForbidden();
        $this->delete(route('products.destroy', $product))->assertForbidden();

        $this->post(route('organizations.store'), ['name' => 'Unauthorized Organization'])
            ->assertForbidden();
        $this->put(route('organizations.update', $organization), ['name' => 'Changed Organization'])
            ->assertForbidden();
        $this->delete(route('organizations.destroy', $organization))->assertForbidden();

        $this->post(route('warehouses.store'), ['name' => 'Unauthorized Warehouse'])
            ->assertForbidden();
        $this->put(route('warehouses.update', $warehouse), ['name' => 'Changed Warehouse'])
            ->assertForbidden();
        $this->delete(route('warehouses.destroy', $warehouse))->assertForbidden();

        $this->post(route('devices.store'), [
            'product_id' => $product->id,
            'serial_number' => 'UNAUTHORIZED-DEVICE-001',
            'condition' => 'new',
        ])->assertForbidden();
        $this->put(route('devices.update', $device), [
            'product_id' => $product->id,
            'serial_number' => 'CHANGED-DEVICE-001',
            'condition' => 'old',
        ])->assertForbidden();
        $this->delete(route('devices.destroy', $device))->assertForbidden();

        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseCount('organizations', 1);
        $this->assertDatabaseCount('warehouses', 1);
        $this->assertDatabaseCount('devices', 1);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'model_name' => 'Authorization Test Router']);
        $this->assertDatabaseHas('organizations', ['id' => $organization->id, 'name' => 'Authorization Test Organization']);
        $this->assertDatabaseHas('warehouses', ['id' => $warehouse->id, 'name' => 'Authorization Test Warehouse']);
        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'serial_number' => 'AUTHORIZATION-DEVICE-001',
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);
    }

    public function test_admin_can_access_master_data_forms_and_manage_warehouses(): void
    {
        [$product, $organization, $warehouse, $device] = $this->createMasterRecords();
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        foreach ([
            route('products.create'), route('products.edit', $product),
            route('organizations.create'), route('organizations.edit', $organization),
            route('warehouses.create'), route('warehouses.edit', $warehouse),
            route('devices.create'), route('devices.edit', $device),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->post(route('warehouses.store'), ['name' => 'Admin Managed Warehouse'])
            ->assertRedirect(route('warehouses.index'));
        $newWarehouse = Warehouse::where('name', 'Admin Managed Warehouse')->firstOrFail();

        $this->put(route('warehouses.update', $newWarehouse), ['name' => 'Updated Admin Warehouse'])
            ->assertRedirect(route('warehouses.index'));
        $this->assertDatabaseHas('warehouses', [
            'id' => $newWarehouse->id,
            'name' => 'Updated Admin Warehouse',
        ]);
    }
}
