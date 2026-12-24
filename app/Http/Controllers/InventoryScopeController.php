<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class InventoryScopeController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'scope_brand' => ['nullable', 'string', Rule::exists('products', 'brand')],
            'scope_product_id' => ['nullable', 'integer', Rule::exists('products', 'id')],
            'scope_device_type' => ['nullable', 'string', Rule::exists('products', 'type')],
        ]);

        $brand = $validated['scope_brand'] ?? null;
        $productId = $validated['scope_product_id'] ?? null;
        $deviceType = $validated['scope_device_type'] ?? null;

        $product = $productId ? Product::find($productId) : null;

        if ($product && $brand && $product->brand !== $brand) {
            return back()->withErrors([
                'scope_product_id' => 'Selected product does not belong to the selected brand.',
            ]);
        }

        if ($product && $deviceType && $product->type !== $deviceType) {
            return back()->withErrors([
                'scope_device_type' => 'Selected device type does not match the selected product.',
            ]);
        }

        if ($brand && $deviceType && !Product::where('brand', $brand)->where('type', $deviceType)->exists()) {
            return back()->withErrors([
                'scope_device_type' => 'Selected device type does not belong to the selected brand.',
            ]);
        }

        session([
            'inventory_scope' => [
                'scope_brand' => $brand,
                'scope_product_id' => $productId,
                'scope_device_type' => $deviceType,
            ],
        ]);

        return back()->with('success', 'Shared inventory scope updated.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('inventory_scope');

        return back()->with('success', 'Shared inventory scope cleared.');
    }
}