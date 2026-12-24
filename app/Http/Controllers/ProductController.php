<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ImageStorageService;
use App\Services\InventoryScopeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display products with live-search support,
     * shared inventory scope, local filters and pagination.
     */
    public function index(
        Request $request,
        InventoryScopeService $inventoryScope
    ) {
        // Apply shared Brand, Product and Device Type scope.
        $query = $inventoryScope->applyToProducts(Product::query());

        // Multi-word search:
        // Every word must match brand, model name or device type.
        if ($request->filled('search')) {
            $searchTerms = preg_split(
                '/\s+/',
                trim($request->input('search')),
                -1,
                PREG_SPLIT_NO_EMPTY
            );

            foreach ($searchTerms as $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('brand', 'like', "%{$term}%")
                        ->orWhere('model_name', 'like', "%{$term}%")
                        ->orWhere('type', 'like', "%{$term}%");
                });
            }
        }

        // Existing local brand filter.
        if ($request->filled('brand')) {
            $query->where('brand', $request->input('brand'));
        }

        // Existing local device type filter.
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $products = $query
            ->orderBy('brand')
            ->orderBy('model_name')
            ->paginate(10)
            ->withQueryString();

        // Keep existing local filter options.
        $brands = Product::query()
            ->whereNotNull('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $types = Product::query()
            ->whereNotNull('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('products.index', compact(
            'products',
            'brands',
            'types'
        ));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'model_name' => 'required|string|max:255',
            'brand' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products')->where(
                    fn($query) => $query->where(
                        'model_name',
                        $request->model_name
                    )
                ),
            ],
            'type' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image_path'] = $request->file('image')
                ->store('products', 'cloudinary');
        }

        unset($validatedData['image']);

        Product::create($validatedData);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    public function show(Product $product)
    {
        return view('products.show', [
            'product' => $product,
        ]);
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
        ]);
    }

    public function update(
        Request $request,
        Product $product,
        ImageStorageService $imageStorage
    ) {
        $validatedData = $request->validate([
            'model_name' => 'required|string|max:255',
            'brand' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products')->where(
                    fn($query) => $query->where(
                        'model_name',
                        $request->model_name
                    )
                )->ignore($product->id),
            ],
            'type' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $oldImage = $product->image_path;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('products', 'cloudinary');

            $validatedData['image_path'] = $newImage;
        } elseif ($request->boolean('remove_image')) {
            $validatedData['image_path'] = null;
        }

        unset($validatedData['image']);

        $product->update($validatedData);

        // Delete old image only after the database update succeeds.
        if (
            $oldImage &&
            ($request->hasFile('image') || $request->boolean('remove_image'))
        ) {
            $imageStorage->delete($oldImage);
        }

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(
        Product $product,
        ImageStorageService $imageStorage
    ) {
        if ($product->devices()->exists()) {
            return redirect()->route('products.index')
                ->with(
                    'error',
                    'This product cannot be deleted because it has registered devices.'
                );
        }

        $oldImage = $product->image_path;

        $product->delete();

        if ($oldImage) {
            $imageStorage->delete($oldImage);
        }

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
