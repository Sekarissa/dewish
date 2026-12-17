<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')
            ->withCount('sellerOrders');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhere('recipient_phone', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('sellerOrders', function ($sellerOrder) use ($search) {
                        $sellerOrder->where('seller_order_number', 'like', "%{$search}%")
                            ->orWhereHas('store', function ($store) use ($search) {
                                $store->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        if ($request->filled('order_status')) {
            $query->where('order_status', $request->order_status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('order_status', 'pending')->count(),
            'processing' => Order::where('order_status', 'processing')->count(),
            'completed' => Order::where('order_status', 'completed')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        $order->load([
            'user',
            'address',
            'payments',
            'sellerOrders.store',
            'sellerOrders.items',
            'sellerOrders.payment',
        ]);

        return view('admin.orders.show', compact('order'));
    }
}
