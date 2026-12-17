<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SellerProductController extends Controller
{
    private function getStore()
    {
        $user = request()->user();

        $store = Store::where('user_id', $user->id)->first();

        if (!$store) {
            abort(403, 'Kamu belum memiliki toko.');
        }

        return $store;
    }

    private function getProduct(Store $store, Product $product): Product
    {
        abort_unless($product->store_id === $store->id, 404);

        return $product;
    }

    public function index(Request $request)
    {
        $store = $this->getStore();

        $query = Product::where('store_id', $store->id)
            ->with(['category', 'images', 'variants'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->paginate(10)->withQueryString();

        return view('seller.products.index', compact('store', 'products'));
    }

    public function create()
    {
        $store = $this->getStore();

        $categories = DB::table('categories')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('seller.products.form', compact(
            'store',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $store = $this->getStore();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'old_price' => ['nullable', 'numeric', 'gt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'draft'])],

            'images' => ['required', 'array', 'min:1', 'max:5'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'variants' => ['nullable', 'array', 'max:20'],
            'variants.*.name' => ['nullable', 'string', 'max:255'],
            'variants.*.sku' => ['nullable', 'string', 'max:100'],
            'variants.*.price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.stock' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $store, $validated) {
            $images = $request->file('images');
            $firstImage = $images[0]->store('products', 'public');

            $product = Product::create([
                'store_id' => $store->id,
                'category_id' => $validated['category_id'],
                'brand_id' => null,
                'name' => $validated['name'],
                'slug' => $this->makeSlug($validated['name']),
                'description' => $validated['description'],
                'price' => $validated['price'],
                'old_price' => $validated['old_price'] ?? null,
                'stock' => $validated['stock'],
                'image' => $firstImage,
                'status' => $validated['status'],
            ]);

            foreach ($images as $index => $image) {
                $path = $index === 0
                    ? $firstImage
                    : $image->store('products', 'public');

                $product->images()->create([
                    'image' => $path,
                    'sort_order' => $index,
                ]);
            }

            $this->saveVariants($product, $validated['variants'] ?? []);
        });

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $store = $this->getStore();
        $product = $this->getProduct($store, $product);

        $product->load(['images', 'variants']);

        $categories = DB::table('categories')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('seller.products.form', compact(
            'store',
            'product',
            'categories'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $store = $this->getStore();
        $product = $this->getProduct($store, $product);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'old_price' => ['nullable', 'numeric', 'gt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'draft'])],

            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'variants' => ['nullable', 'array', 'max:20'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.name' => ['nullable', 'string', 'max:255'],
            'variants.*.sku' => ['nullable', 'string', 'max:100'],
            'variants.*.price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.stock' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $product, $validated) {
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $this->makeSlug($validated['name'], $product->id),
                'description' => $validated['description'],
                'price' => $validated['price'],
                'old_price' => $validated['old_price'] ?? null,
                'stock' => $validated['stock'],
                'status' => $validated['status'],
            ]);

            if ($request->hasFile('images')) {
                $oldPaths = $product->images()->pluck('image')->all();

                if ($product->image) {
                    $oldPaths[] = $product->image;
                }

                $product->images()->delete();

                $newPaths = [];

                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('products', 'public');
                    $newPaths[] = $path;

                    $product->images()->create([
                        'image' => $path,
                        'sort_order' => $index,
                    ]);
                }

                $product->update([
                    'image' => $newPaths[0],
                ]);

                foreach (array_unique($oldPaths) as $oldPath) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $this->saveVariants($product, $validated['variants'] ?? []);
        });

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $store = $this->getStore();
        $product = $this->getProduct($store, $product);

        if ($product->orderItems()->exists() || $product->reviews()->exists()) {
            return back()->with(
                'error',
                'Produk memiliki riwayat pesanan atau ulasan. Ubah statusnya menjadi draft jika tidak ingin menjualnya lagi.'
            );
        }

        DB::transaction(function () use ($product) {
            $paths = $product->images()->pluck('image')->all();

            if ($product->image) {
                $paths[] = $product->image;
            }

            $product->cartItems()->delete();
            $product->wishlistItems()->delete();
            $product->variants()->delete();
            $product->images()->delete();
            $product->delete();

            foreach (array_unique($paths) as $path) {
                Storage::disk('public')->delete($path);
            }
        });

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function saveVariants(Product $product, array $variants): void
    {
        $submittedIds = [];

        foreach ($variants as $variantData) {
            if (empty($variantData['name'])) {
                continue;
            }

            $variantId = $variantData['id'] ?? null;

            $data = [
                'name' => $variantData['name'],
                'sku' => $variantData['sku'] ?? null,
                'price' => $variantData['price'] ?? $product->price,
                'stock' => $variantData['stock'] ?? 0,
                'is_active' => true,
            ];

            if ($variantId) {
                $variant = $product->variants()
                    ->whereKey($variantId)
                    ->first();

                if ($variant) {
                    $variant->update($data);
                    $submittedIds[] = $variant->id;
                    continue;
                }
            }

            $newVariant = $product->variants()->create($data);
            $submittedIds[] = $newVariant->id;
        }

        $unusedVariants = $product->variants()
            ->whereNotIn('id', $submittedIds);

        $unusedVariants->update(['is_active' => false]);
    }

    private function makeSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (
            Product::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
