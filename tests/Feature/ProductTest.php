<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\Device;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_a_product(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->post(route('products.store'), [
            'model_name' => 'Archer C6',
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);

        $response->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'model_name' => 'Archer C6',
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);
    }

    public function test_user_can_update_a_product(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $product = Product::create([
            'model_name' => 'Archer C6',
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);

        $response = $this->actingAs($user)->put(
            route('products.update', $product),
            [
                'model_name' => 'Archer C7',
                'brand' => 'TP-Link',
                'type' => 'Router',
            ]
        );

        $response->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'model_name' => 'Archer C7',
            'brand' => 'TP-Link',
        ]);
    }

    public function test_user_can_delete_a_product(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $product = Product::create([
            'model_name' => 'Archer C6',
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);

        $response = $this->actingAs($user)->delete(
            route('products.destroy', $product)
        );

        $response->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_product_with_registered_devices_cannot_be_deleted(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $product = Product::create([
            'model_name' => 'Delete Protected Router',
            'brand' => 'Test Brand',
            'type' => 'Router',
        ]);

        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'PRODUCT-DELETE-TEST-001',
            'condition' => 'new',
        ]);

        $response = $this->actingAs($user)->delete(
            route('products.destroy', $product)
        );

        $response->assertRedirect(route('products.index'));

        $response->assertSessionHas(
            'error',
            'This product cannot be deleted because it has registered devices.'
        );

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'model_name' => 'Delete Protected Router',
        ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'serial_number' => 'PRODUCT-DELETE-TEST-001',
            'product_id' => $product->id,
        ]);
    }

    public function test_duplicate_product_model_and_brand_are_rejected(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        Product::create([
            'model_name' => 'Archer C6',
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);

        $response = $this->actingAs($user)->post(route('products.store'), [
            'model_name' => 'Archer C6',
            'brand' => 'TP-Link',
            'type' => 'Router',
        ]);

        $response->assertSessionHasErrors('brand');
    }
}
