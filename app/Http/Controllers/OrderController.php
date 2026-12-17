<?php

namespace App\Http\Controllers;

use App\Models\SellerOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function confirmReceived(Request $request, int $sellerOrder)
    {
        DB::transaction(function () use ($request, $sellerOrder) {

            $sellerOrderData = SellerOrder::whereKey($sellerOrder)
                ->whereHas('order', function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id);
                })
                ->lockForUpdate()
                ->firstOrFail();

            if ($sellerOrderData->status !== 'shipped') {
                throw ValidationException::withMessages([
                    'order' => 'Only shipped orders can be marked as received.',
                ]);
            }

            $sellerOrderData->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $order = $sellerOrderData->order()
                ->lockForUpdate()
                ->firstOrFail();

            $allCompleted = !$order->sellerOrders()
                ->where('status', '!=', 'completed')
                ->exists();

            if ($allCompleted) {
                $order->update([
                    'order_status' => 'completed',
                    'completed_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('account')
            ->with('success', 'Your order has been completed. Thank you for shopping with DEWISH!');
    }
}
