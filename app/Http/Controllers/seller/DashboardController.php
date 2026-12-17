<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $user = request()->user();

        $store = Store::where('user_id', $user->id)->first();

        if (!$store) {
            return redirect()
                ->route('seller.apply')
                ->with('error', 'Toko belum tersedia. Silakan ajukan pendaftaran seller terlebih dahulu.');
        }

        // Ambil profil seller untuk nama dan foto profil.
        $profile = $user->sellerProfile()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $user->name,
                'contact_email' => $user->email,
                'phone' => $user->phone,
            ]
        );

        // Produk milik toko yang sedang login.
        $products = Product::where('store_id', $store->id);

        $totalProducts = (clone $products)->count();

        $activeProducts = (clone $products)
            ->where('status', 'active')
            ->count();

        $draftProducts = (clone $products)
            ->where('status', 'draft')
            ->count();

        $lowStockProducts = (clone $products)
            ->where('stock', '<=', 5)
            ->count();

        // Total unit terjual berdasarkan data produk.
        $totalSold = (clone $products)->sum('sold_count');

        // Produk terbaru.
        $latestProducts = (clone $products)
            ->latest()
            ->take(5)
            ->get();

        // Produk dengan penjualan tertinggi.
        $bestSellingProducts = (clone $products)
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();

        // Jumlah follower, hanya jika tabel dan kolom tersedia.
        $totalFollowers = 0;

        if (
            Schema::hasTable('store_followers') &&
            Schema::hasColumn('store_followers', 'store_id')
        ) {
            $totalFollowers = DB::table('store_followers')
                ->where('store_id', $store->id)
                ->count();
        }

        return view('seller.dashboard', compact(
            'store',
            'profile',
            'totalProducts',
            'activeProducts',
            'draftProducts',
            'lowStockProducts',
            'totalSold',
            'totalFollowers',
            'latestProducts',
            'bestSellingProducts'
        ));
    }
}
