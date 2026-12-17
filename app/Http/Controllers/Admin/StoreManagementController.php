<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Store::with(['user.sellerProfile'])
            ->withCount(['products', 'sellerOrders']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($request->type, ['official', 'reseller'])) {
            $query->where('store_type', $request->type);
        }

        if (in_array($request->status, ['active', 'suspended'])) {
            $query->where('status', $request->status);
        }

        $stores = $query->latest()->paginate(10)->withQueryString();

        return view('admin.stores.index', compact('stores'));
    }

    public function show(Store $store)
    {
        $store->load(['user.sellerProfile'])
            ->loadCount(['products', 'sellerOrders']);

        $products = $store->products()
            ->latest()
            ->paginate(10);

        return view('admin.stores.show', compact('store', 'products'));
    }

    public function toggleStatus(Store $store)
    {
        $newStatus = $store->status === 'active'
            ? 'suspended'
            : 'active';

        $store->update([
            'status' => $newStatus,
        ]);

        $message = $newStatus === 'suspended'
            ? 'Toko berhasil ditangguhkan.'
            : 'Toko berhasil diaktifkan kembali.';

        return back()->with('success', $message);
    }
}
