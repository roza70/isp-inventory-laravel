<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InventoryImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Prevent tests from making real Cloudinary API requests.
        Storage::fake('cloudinary');
    }

    public function test_product_image_can_be_uploaded_replaced_and_removed(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->post(route('products.store'), [
            'model_name' => 'Image Router',
            'brand' => 'Test',
            'type' => 'Router',
            'image' => UploadedFile::fake()->create('first.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('products.index'));

        $product = Product::where('model_name', 'Image Router')->firstOrFail();
        $oldPath = $product->image_path;

        Storage::disk('cloudinary')->assertExists($oldPath);

        $this->put(route('products.update', $product), [
            'model_name' => 'Image Router',
            'brand' => 'Test',
            'type' => 'Router',
            'image' => UploadedFile::fake()->create('replacement.webp', 100, 'image/webp'),
        ])->assertRedirect(route('products.index'));

        $product->refresh();

        Storage::disk('cloudinary')->assertMissing($oldPath);
        Storage::disk('cloudinary')->assertExists($product->image_path);

        $currentPath = $product->image_path;

        $this->put(route('products.update', $product), [
            'model_name' => 'Image Router',
            'brand' => 'Test',
            'type' => 'Router',
            'remove_image' => '1',
        ])->assertRedirect(route('products.index'));

        $this->assertNull($product->fresh()->image_path);
        Storage::disk('cloudinary')->assertMissing($currentPath);
    }

    public function test_device_image_can_be_uploaded_replaced_and_removed(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);

        $product = Product::create([
            'model_name' => 'Device Image Router',
            'brand' => 'Test',
            'type' => 'Router',
        ]);

        $this->actingAs($admin);

        $this->post(route('devices.store'), [
            'product_id' => $product->id,
            'device_type' => $product->type,
            'condition' => 'new',
            'quantity' => 1,
            'received_date' => now()->toDateString(),
            'devices' => [
                [
                    'serial_number' => 'IMG-DEVICE-1',
                    'mac_address' => null,
                ],
            ],
            'image' => UploadedFile::fake()->create('first.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('devices.index'));

        $device = Device::where('serial_number', 'IMG-DEVICE-1')->firstOrFail();
        $oldPath = $device->image_path;

        Storage::disk('cloudinary')->assertExists($oldPath);

        $this->put(route('devices.update', $device), [
            'product_id' => $product->id,
            'serial_number' => 'IMG-DEVICE-1',
            'condition' => 'new',
            'image' => UploadedFile::fake()->create('replacement.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('devices.index'));

        $device->refresh();

        Storage::disk('cloudinary')->assertMissing($oldPath);
        Storage::disk('cloudinary')->assertExists($device->image_path);

        $newPath = $device->image_path;

        $this->put(route('devices.update', $device), [
            'product_id' => $product->id,
            'serial_number' => 'IMG-DEVICE-1',
            'condition' => 'new',
            'remove_image' => '1',
        ])->assertRedirect(route('devices.index'));

        $this->assertNull($device->fresh()->image_path);
        Storage::disk('cloudinary')->assertMissing($newPath);
    }

    public function test_device_image_falls_back_to_product_then_placeholder(): void
    {
        Storage::fake('public');

        $product = Product::create([
            'model_name' => 'Fallback Router',
            'brand' => 'Test',
            'type' => 'Router',
        ]);

        $product->image_path = UploadedFile::fake()
            ->create('product.jpg', 100, 'image/jpeg')
            ->store('products', 'public');

        $product->save();

        $device = Device::create([
            'product_id' => $product->id,
            'serial_number' => 'IMG-FALLBACK',
            'condition' => 'new',
        ]);

        $this->assertSame(
            Storage::disk('public')->url($product->image_path),
            $device->image_url
        );

        $device->image_path = UploadedFile::fake()
            ->create('device.jpg', 100, 'image/jpeg')
            ->store('devices', 'public');

        $device->save();

        $this->assertSame(
            Storage::disk('public')->url($device->image_path),
            $device->fresh()->image_url
        );

        Storage::disk('public')->delete($device->image_path);
        Storage::disk('public')->delete($product->image_path);

        $this->assertSame(
            asset('images/device-placeholder.svg'),
            $device->fresh()->image_url
        );
    }

    public function test_image_uploads_reject_non_images_and_listing_supports_both_views(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);

        $product = Product::create([
            'model_name' => 'Views Router',
            'brand' => 'Test',
            'type' => 'Router',
        ]);

        $this->actingAs($admin)->post(route('products.store'), [
            'model_name' => 'Invalid Image Product',
            'brand' => 'Test',
            'type' => 'Router',
            'image' => UploadedFile::fake()->create('document.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        $this->actingAs($admin)->post(route('products.store'), [
            'model_name' => 'Oversized Image Product',
            'brand' => 'Test',
            'type' => 'Router',
            'image' => UploadedFile::fake()->create('large.jpg', 5121, 'image/jpeg'),
        ])->assertSessionHasErrors('image');

        Device::create([
            'product_id' => $product->id,
            'serial_number' => 'VIEW-DEVICE',
            'condition' => 'new',
        ]);

        $this->get(route('devices.index'))
            ->assertOk()
            ->assertSee('Table');

        $this->get(route('devices.index', [
            'view' => 'cards',
            'serial_number' => 'VIEW',
        ]))
            ->assertOk()
            ->assertSee('VIEW-DEVICE')
            ->assertSee('Cards');
    }
}
