<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GlobalSearchController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */

        $products = Product::with(['brand', 'store'])
            ->where('status', 'active')
            ->whereHas('store', function ($query) {
                $query->where('status', 'active');
            })
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('brand', function ($brandQuery) use ($search) {
                        $brandQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('store', function ($storeQuery) use ($search) {
                        $storeQuery->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->limit(12)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | BRANDS
        |--------------------------------------------------------------------------
        | Brands directory DEWISH mengambil daftar toko aktif.
        | Karena itu, Mirabelle juga harus dicari dari tabel stores.
        */

        $brands = DB::table('stores')
            ->leftJoin('seller_profiles', 'seller_profiles.user_id', '=', 'stores.user_id')
            ->where('stores.status', 'active')
            ->where('stores.name', 'like', "%{$search}%")
            ->select(
                'stores.id',
                'stores.name',
                'stores.logo',
                'stores.slug as store_slug',
                'stores.name as store_name',
                'stores.store_type',
                'seller_profiles.avatar as seller_avatar'
            )
            ->orderBy('stores.name')
            ->limit(12)
            ->get();
        /*
        |--------------------------------------------------------------------------
        | INGREDIENTS
        |--------------------------------------------------------------------------
        */

        $ingredients = DB::table('ingredients')
            ->where('name', 'like', "%{$search}%")
            ->orWhere('benefits', 'like', "%{$search}%")
            ->orderBy('name')
            ->limit(12)
            ->get();

        return view('search.index', compact(
            'search',
            'products',
            'brands',
            'ingredients'
        ));
    }
}
