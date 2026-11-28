<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Product;
use App\Models\User;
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
}
