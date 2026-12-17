<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['store', 'category', 'brand'])
            ->latest();

        // Search product
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('store', function ($store) use ($search) {
                        $store->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('brand', function ($brand) use ($search) {
                        $brand->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter status
        if (in_array($request->status, ['active', 'inactive'])) {
            $query->where('status', $request->status);
        }

        $products = $query->paginate(10)->withQueryString();

        $categories = \App\Models\Category::orderBy('name')->get();

        return view('admin.products.index', compact(
            'products',
            'categories'
        ));
    }

    public function toggleStatus(Product $product)
    {
        $product->update([
            'status' => $product->status === 'active'
                ? 'inactive'
                : 'active',
        ]);

        return back()->with(
            'success',
            $product->status === 'active'
                ? 'Product has been activated.'
                : 'Product has been deactivated.'
        );
    }
}
