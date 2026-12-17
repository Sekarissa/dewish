<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrandsController extends Controller
{
    public function index(Request $request)
    {
        $stores = DB::table('stores')
            ->leftJoin(
                'seller_profiles',
                'seller_profiles.user_id',
                '=',
                'stores.user_id'
            )
            ->select(
                'stores.*',
                'seller_profiles.avatar as seller_avatar'
            )
            ->where('stores.status', 'active')
            ->orderBy('stores.name')
            ->get();

        foreach ($stores as $store) {
            $store->brand_names = DB::table('brands')
                ->where('store_id', $store->id)
                ->where('is_active', true)
                ->pluck('name')
                ->implode(' ');
        }

        return view('brands.index', compact('stores'));
    }
}
