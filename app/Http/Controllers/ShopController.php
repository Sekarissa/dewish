<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with([
            'store',
            'brand',
            'category',
        ])
            ->where('status', 'active')
            ->whereHas('store', function ($storeQuery) {
                $storeQuery->where('status', 'active');
            });

        // Pencarian nama produk, brand, dan toko
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('brand', function ($brandQuery) use ($search) {
                        $brandQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('store', function ($storeQuery) use ($search) {
                        $storeQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->whereHas('category', function ($categoryQuery) use ($request) {
                $categoryQuery->where('name', $request->category);
            });
        }

        // Sorting
        switch ($request->input('sort')) {
            case 'low':
                $query->orderBy('price', 'asc');
                break;

            case 'high':
                $query->orderBy('price', 'desc');
                break;

            case 'name':
                $query->orderBy('name', 'asc');
                break;

            case 'popular':
                $query->orderByDesc('sold_count');
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        return view('shop.index', compact('products'));
    }
}
