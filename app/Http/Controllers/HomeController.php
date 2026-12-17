<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | PENJUALAN PRODUK 30 HARI TERAKHIR
        |--------------------------------------------------------------------------
        */

        $periodSales = DB::table('order_items as oi')
            ->join('seller_orders as so', 'so.id', '=', 'oi.seller_order_id')
            ->join('payments as p', 'p.seller_order_id', '=', 'so.id')
            ->where('p.status', 'paid')
            ->where('so.status', '!=', 'cancelled')
            ->where('so.created_at', '>=', now()->subDays(30))
            ->select('oi.product_id')
            ->selectRaw('SUM(oi.quantity) as period_sold')
            ->groupBy('oi.product_id');

        /*
        |--------------------------------------------------------------------------
        | TOTAL PENJUALAN SEPANJANG MASA
        |--------------------------------------------------------------------------
        */

        $allTimeSales = DB::table('order_items as oi')
            ->join('seller_orders as so', 'so.id', '=', 'oi.seller_order_id')
            ->join('payments as p', 'p.seller_order_id', '=', 'so.id')
            ->where('p.status', 'paid')
            ->where('so.status', '!=', 'cancelled')
            ->select('oi.product_id')
            ->selectRaw('SUM(oi.quantity) as total_sold')
            ->groupBy('oi.product_id');

        /*
        |--------------------------------------------------------------------------
        | TRENDING OFFICIAL STORES
        |--------------------------------------------------------------------------
        */

        $storePeriodSales = DB::table('seller_orders as so')
            ->join('order_items as oi', 'oi.seller_order_id', '=', 'so.id')
            ->join('payments as p', 'p.seller_order_id', '=', 'so.id')
            ->where('p.status', 'paid')
            ->where('so.status', '!=', 'cancelled')
            ->where('so.created_at', '>=', now()->subDays(30))
            ->select('so.store_id')
            ->selectRaw('SUM(oi.quantity) as period_sold')
            ->groupBy('so.store_id');

        $trendingOfficialStores = Store::query()
            ->select('stores.*', 'brands.name as brand_name')
            ->leftJoin('brands', function ($join) {
                $join->on('brands.store_id', '=', 'stores.id')
                    ->where('brands.is_active', true);
            })
            ->joinSub($storePeriodSales, 'store_sales', function ($join) {
                $join->on('store_sales.store_id', '=', 'stores.id');
            })
            ->where('stores.status', 'active')
            ->where('stores.store_type', 'official')
            ->orderByDesc('store_sales.period_sold')
            ->limit(3)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | FEATURED OFFICIAL BRANDS
        |--------------------------------------------------------------------------
        */

        $featuredOfficialStores = Brand::query()
            ->where('is_active', true)
            ->whereHas('store', function ($query) {
                $query->where('status', 'active')
                    ->where('store_type', 'official');
            })
            ->with('store')
            ->orderBy('name')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | TRENDING NOW
        |--------------------------------------------------------------------------
        */

        $trending = Product::query()
            ->select('products.*', 'sales_30_days.period_sold')
            ->joinSub($periodSales, 'sales_30_days', function ($join) {
                $join->on('sales_30_days.product_id', '=', 'products.id');
            })
            ->with([
                'brand' => function ($query) {
                    $query->where('is_active', true);
                },
                'store',
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('products.status', 'active')
            ->whereHas('store', function ($query) {
                $query->where('status', 'active');
            })
            ->orderByDesc('sales_30_days.period_sold')
            ->limit(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | BEAUTY BESTIES
        |--------------------------------------------------------------------------
        */

        $bestSellers = Product::query()
            ->select('products.*', 'all_time_sales.total_sold')
            ->joinSub($allTimeSales, 'all_time_sales', function ($join) {
                $join->on('all_time_sales.product_id', '=', 'products.id');
            })
            ->with([
                'brand' => function ($query) {
                    $query->where('is_active', true);
                },
                'store',
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('products.status', 'active')
            ->whereHas('store', function ($query) {
                $query->where('status', 'active');
            })
            ->orderByDesc('all_time_sales.total_sold')
            ->limit(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | SHOP ALL PRODUCTS
        |--------------------------------------------------------------------------
        */

        $productQuery = Product::with([
            'store',
            'brand',
            'category',
        ])
            ->where('status', 'active')
            ->whereHas('store', function ($storeQuery) {
                $storeQuery->where('status', 'active');
            });

        // Search produk, brand, dan toko
        if ($request->filled('search')) {
            $search = trim($request->search);

            $productQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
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
            $productQuery->whereHas('category', function ($categoryQuery) use ($request) {
                $categoryQuery->where('name', $request->category);
            });
        }

        // Sorting
        switch ($request->input('sort')) {
            case 'low':
                $productQuery->orderBy('price', 'asc');
                break;

            case 'high':
                $productQuery->orderBy('price', 'desc');
                break;

            case 'name':
                $productQuery->orderBy('name', 'asc');
                break;

            case 'popular':
                $productQuery->orderByDesc('sold_count');
                break;

            default:
                $productQuery->latest();
                break;
        }

        $products = $productQuery->paginate(12)->withQueryString();

        return view('home', compact(
            'trendingOfficialStores',
            'featuredOfficialStores',
            'trending',
            'bestSellers',
            'products'
        ));
    }
}
