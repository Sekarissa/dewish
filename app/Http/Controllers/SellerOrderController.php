<?php

namespace App\Http\Controllers;

use App\Models\SellerOrder;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SellerOrderController extends Controller
{
    public function index()
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        $sellerOrders = SellerOrder::with([
            'order.user',
            'items',
            'payment',
        ])
            ->where('store_id', $store->id)
            ->latest()
            ->paginate(15);

        return view('seller.orders.index', compact(
            'store',
            'sellerOrders'
        ));
    }

    public function show(int $sellerOrderId)
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        $sellerOrder = SellerOrder::with([
            'order.user',
            'items',
            'payment',
        ])
            ->where('store_id', $store->id)
            ->whereKey($sellerOrderId)
            ->firstOrFail();

        return view('seller.orders.show', compact(
            'store',
            'sellerOrder'
        ));
    }

    public function ship(Request $request, int $sellerOrderId)
    {
        $validated = $request->validate([
            'shipping_courier' => [
                'required',
                'string',
                'max:100',
            ],
            'tracking_number' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $store = Store::where('user_id', Auth::id())->firstOrFail();

        DB::transaction(function () use (
            $sellerOrderId,
            $store,
            $validated
        ) {
            $sellerOrder = SellerOrder::where('store_id', $store->id)
                ->whereKey($sellerOrderId)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($sellerOrder->status, ['processing', 'shipped'], true)) {
                throw ValidationException::withMessages([
                    'tracking_number' => 'Tracking can only be added when the order is being processed or has been shipped.',
                ]);
            }

            $sellerOrder->update([
                'shipping_courier' => trim($validated['shipping_courier']),
                'tracking_number' => trim($validated['tracking_number']),
                'status' => 'shipped',
                'shipped_at' => $sellerOrder->shipped_at ?? now(),
            ]);
        });

        return redirect()
            ->route('seller.orders.show', $sellerOrderId)
            ->with('success', 'Shipping information has been saved.');
    }
}
