<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Store;
use App\Models\Order;
use App\Models\SellerApplication;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::where('role', 'customer')->count(),
            'sellers' => User::where('role', 'seller')->count(),
            'stores' => Store::count(),
            'products' => Product::count(),
            'orders' => Order::count(),
            'applications' => SellerApplication::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
