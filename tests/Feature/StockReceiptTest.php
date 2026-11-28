<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_receive_a_device_into_stock(): void
    {
        $user = User::factory()->create();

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

        $response = $this->actingAs($user)->post(
            route('stock-receipts.store'),
            [
                'product_id' => $product->id,
                'serial_number' => 'RECEIPT-SN-001',
                'mac_address' => null,
                'condition' => 'new',
                'warehouse_id' => $warehouse->id,
                'received_date' => '2026-11-24',
                'remarks' => 'New device received',
            ]
        );

        $response->assertRedirect(route('stock-receipts.index'));

        $this->assertDatabaseHas('devices', [
            'product_id' => $product->id,
            'serial_number' => 'RECEIPT-SN-001',
            'condition' => 'new',
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);

        $device = Device::where(
            'serial_number',
            'RECEIPT-SN-001'
        )->firstOrFail();

        $this->assertDatabaseHas('stock_receipts', [
            'device_id' => $device->id,
            'warehouse_id' => $warehouse->id,
            'received_date' => '2026-11-24',
            'remarks' => 'New device received',
        ]);
    }

    public function test_stock_receipt_requires_serial_number_or_mac_address(): void
    {
        $user = User::factory()->create();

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

        $response = $this->actingAs($user)->post(
            route('stock-receipts.store'),
            [
                'product_id' => $product->id,
                'serial_number' => null,
                'mac_address' => null,
                'condition' => 'new',
                'warehouse_id' => $warehouse->id,
                'received_date' => '2026-11-24',
                'remarks' => null,
            ]
        );

        // Only serial_number receives the combined validation error.
        $response->assertSessionHasErrors('serial_number');

        // Invalid receipt must not create either record.
        $this->assertDatabaseCount('devices', 0);
        $this->assertDatabaseCount('stock_receipts', 0);
    }

    public function test_user_can_receive_device_using_mac_address_only(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'model_name' => 'HG8145V5',
            'brand' => 'Huawei',
            'type' => 'ONU',
        ]);

        $warehouse = Warehouse::create([
            'name' => 'Main Warehouse',
            'location' => 'Dhaka',
            'remarks' => null,
        ]);

        $response = $this->actingAs($user)->post(
            route('stock-receipts.store'),
            [
                'product_id' => $product->id,
                'serial_number' => null,
                'mac_address' => 'AA:BB:CC:DD:EE:11',
                'condition' => 'old',
                'warehouse_id' => $warehouse->id,
                'received_date' => '2026-11-24',
                'remarks' => null,
            ]
        );

        $response->assertRedirect(route('stock-receipts.index'));

        $this->assertDatabaseHas('devices', [
            'product_id' => $product->id,
            'mac_address' => 'AA:BB:CC:DD:EE:11',
            'condition' => 'old',
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);

        $this->assertDatabaseCount('stock_receipts', 1);
    }

    public function test_duplicate_serial_number_is_rejected(): void
    {
        $user = User::factory()->create();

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

        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'DUPLICATE-SN-001',
            'condition' => 'new',
            'status' => 'in_stock',
            'current_warehouse_id' => $warehouse->id,
        ]);

        $response = $this->actingAs($user)->post(
            route('stock-receipts.store'),
            [
                'product_id' => $product->id,
                'serial_number' => 'DUPLICATE-SN-001',
                'mac_address' => null,
                'condition' => 'new',
                'warehouse_id' => $warehouse->id,
                'received_date' => '2026-11-24',
                'remarks' => null,
            ]
        );

        $response->assertSessionHasErrors('serial_number');

        $this->assertDatabaseCount('devices', 1);
        $this->assertDatabaseCount('stock_receipts', 0);
    }
}
