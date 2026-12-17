<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'order_item_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:255'],
            'comment' => ['required', 'string', 'max:3000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $product,
                &$imagePath
            ) {
                // Pastikan item pembelian benar-benar milik customer,
                // produknya sesuai, dan pesanan sudah selesai.
                $orderItem = DB::table('order_items')
                    ->join(
                        'seller_orders',
                        'seller_orders.id',
                        '=',
                        'order_items.seller_order_id'
                    )
                    ->join(
                        'orders',
                        'orders.id',
                        '=',
                        'seller_orders.order_id'
                    )
                    ->where('order_items.id', $validated['order_item_id'])
                    ->where('order_items.product_id', $product->id)
                    ->where('orders.user_id', $request->user()->getAuthIdentifier())
                    ->whereNotNull('seller_orders.completed_at')
                    ->select('order_items.id')
                    ->lockForUpdate()
                    ->first();

                if (!$orderItem) {
                    throw ValidationException::withMessages([
                        'order_item_id' => 'Pembelian tidak ditemukan atau pesanan belum selesai.',
                    ]);
                }

                // Satu item pembelian hanya boleh direview satu kali.
                $alreadyReviewed = Review::where(
                    'order_item_id',
                    $orderItem->id
                )->exists();

                if ($alreadyReviewed) {
                    throw ValidationException::withMessages([
                        'order_item_id' => 'Pembelian ini sudah memiliki review.',
                    ]);
                }

                if ($request->hasFile('image')) {
                    $imagePath = $request->file('image')
                        ->store('reviews', 'public');
                }

                Review::create([
                    'user_id' => $request->user()->getAuthIdentifier(),
                    'product_id' => $product->id,
                    'order_item_id' => $orderItem->id,
                    'rating' => $validated['rating'],
                    'title' => $validated['title'] ?? null,
                    'comment' => $validated['comment'],
                    'image' => $imagePath,
                    'is_verified_purchase' => true,
                    'status' => 'published',
                ]);
            });
        } catch (\Throwable $e) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return back()->with('review_success', 'Your review has been published!');
    }
}
