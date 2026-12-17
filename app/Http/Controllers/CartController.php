<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        return view('cart.index');
    }

    /**
     * Mengambil isi cart milik user yang sedang login.
     */
    public function data()
    {
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        $cart->load([
            'items.product.brand',
            'items.product.store',
            'items.variant',
        ]);

        $items = $cart->items->map(function ($item) {
            $product = $item->product;
            $variant = $item->variant;

            if (!$product) {
                return null;
            }

            return [
                'cart_item_id' => $item->id,
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'store_id' => $product->store_id,
                'name' => $product->name,
                'brand' => $product->brand?->name ?? '',
                'store' => $product->store?->name ?? '',
                'price' => (float) ($variant?->price ?? $product->price),
                'image' => $product->image
                    ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])
                        ? $product->image
                        : asset('storage/' . $product->image))
                    : asset('images/no-product-image.png'),
                'qty' => (int) $item->quantity,
            ];
        })->filter()->values();

        return response()->json([
            'items' => $items,
            'count' => $items->sum('qty'),
        ]);
    }

    /**
     * Menambahkan produk ke cart.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'product_variant_id' => [
                'nullable',
                'integer',
                'exists:product_variants,id',
            ],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        return DB::transaction(function () use ($validated) {
            $cart = Cart::firstOrCreate([
                'user_id' => Auth::id(),
            ]);

            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $variant = null;

            if (!empty($validated['product_variant_id'])) {
                $variant = $product->variants()
                    ->whereKey($validated['product_variant_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$variant->is_active) {
                    return response()->json([
                        'message' => 'This product variant is unavailable.',
                    ], 422);
                }
            }

            $stock = (int) ($variant
                ? $variant->stock
                : $product->stock);

            if ($stock < 1) {
                return response()->json([
                    'message' => 'This product is out of stock.',
                ], 422);
            }

            $item = $cart->items()
                ->where('product_id', $product->id)
                ->where('product_variant_id', $variant?->id)
                ->lockForUpdate()
                ->first();

            $newQuantity = ($item?->quantity ?? 0)
                + $validated['quantity'];

            if ($newQuantity > $stock) {
                return response()->json([
                    'message' => 'The requested quantity exceeds available stock.',
                ], 422);
            }

            if ($item) {
                $item->update([
                    'quantity' => $newQuantity,
                ]);
            } else {
                $item = $cart->items()->create([
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'quantity' => $validated['quantity'],
                ]);
            }

            return response()->json([
                'message' => 'Product added to shopping bag.',
                'cart_item_id' => $item->id,
            ], 201);
        });
    }

    /**
     * Mengubah jumlah produk di cart.
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        return DB::transaction(function () use ($validated, $id) {
            $cart = Cart::where('user_id', Auth::id())
                ->firstOrFail();

            $item = $cart->items()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $product = Product::whereKey($item->product_id)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                return response()->json([
                    'message' => 'This product is no longer available.',
                ], 422);
            }

            $variant = null;

            if ($item->product_variant_id) {
                $variant = $product->variants()
                    ->whereKey($item->product_variant_id)
                    ->lockForUpdate()
                    ->first();

                if (!$variant || !$variant->is_active) {
                    return response()->json([
                        'message' => 'This product variant is unavailable.',
                    ], 422);
                }
            }

            $stock = (int) ($variant
                ? $variant->stock
                : $product->stock);

            if ($validated['quantity'] > $stock) {
                return response()->json([
                    'message' => 'The requested quantity exceeds available stock.',
                ], 422);
            }

            $item->update([
                'quantity' => $validated['quantity'],
            ]);

            return response()->json([
                'message' => 'Cart quantity updated.',
            ]);
        });
    }

    /**
     * Menghapus satu produk dari cart.
     */
    public function destroy(int $id)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->firstOrFail();

        $cart->items()
            ->whereKey($id)
            ->delete();

        return response()->json([
            'message' => 'Product removed from shopping bag.',
        ]);
    }

    /**
     * Mengosongkan seluruh cart.
     */
    public function clear()
    {
        $cart = Cart::where('user_id', Auth::id())->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return response()->json([
            'message' => 'Shopping bag cleared.',
        ]);
    }
}
