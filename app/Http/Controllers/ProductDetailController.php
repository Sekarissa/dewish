<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class ProductDetailController extends Controller
{
    public function show($slug)
    {
        $product = Product::with([
            'store.user.sellerProfile',
            'brand',
            'category',
        ])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->whereHas('store', function ($query) {
                $query->where('status', 'active');
            })
            ->firstOrFail();

        $reviews = Review::with('user')
            ->where('product_id', $product->id)
            ->where('status', 'published')
            ->latest()
            ->get();

        $reviewCount = $reviews->count();

        $averageRating = $reviewCount > 0
            ? round($reviews->avg('rating'), 1)
            : 0;

        // Pembelian selesai yang belum pernah direview oleh customer.
        $reviewableOrderItems = DB::table('order_items')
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
            ->leftJoin(
                'reviews',
                'reviews.order_item_id',
                '=',
                'order_items.id'
            )
            ->where('order_items.product_id', $product->id)
            ->where('orders.user_id', request()->user()?->getAuthIdentifier())
            ->whereNotNull('seller_orders.completed_at')
            ->whereNull('reviews.id')
            ->select(
                'order_items.id',
                'orders.order_number',
                'seller_orders.completed_at'
            )
            ->orderByDesc('seller_orders.completed_at')
            ->get();

        return view('products.show', compact(
            'product',
            'reviews',
            'reviewCount',
            'averageRating',
            'reviewableOrderItems'
        ));
    }
}
