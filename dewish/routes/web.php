<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\SellerApplicationController as UserSellerApplicationController;
use App\Http\Controllers\Admin\SellerApplicationController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\SellerProfileController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\Admin\IngredientController as AdminIngredientController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\BrandsController;
use App\Http\Controllers\Seller\SellerProductController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\Admin\StoreManagementController;
use App\Http\Controllers\Admin\OrderMonitoringController;
use App\Http\Controllers\Admin\IngredientManagementController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\Admin\SupportTicketController as AdminSupportTicketController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Seller\StorePaymentMethodController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SellerOrderController;


// ==================================================
// PUBLIC CUSTOMER PAGES - GUEST BOLEH AKSES
// ==================================================

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [ShopController::class, 'index'])
    ->name('shop');
Route::get('/ingredients', [IngredientController::class, 'index'])
    ->name('ingredients.index');
Route::get('/brands', [BrandsController::class, 'index'])->name('brands');
Route::get('/deals', function () {
    $deals = \Illuminate\Support\Facades\DB::table('products')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->where('products.status', 'active')
        ->whereNotNull('products.old_price')
        ->whereColumn('products.old_price', '>', 'products.price')
        ->select('products.*', 'brands.name as brand')
        ->orderByRaw('(products.old_price - products.price) / products.old_price DESC')
        ->get()
        ->map(function ($product) {
            $product->sold = $product->sold_count ?? 0;

            $product->discount_percent = $product->old_price > 0
                ? round((($product->old_price - $product->price) / $product->old_price) * 100)
                : 0;

            return $product;
        });

    $maxDiscount = $deals->max('discount_percent') ?? 0;

    return view('deals.index', compact('deals', 'maxDiscount'));
})->name('deals');
Route::view('/categories', 'categories.index')->name('categories');
Route::get('/search', [GlobalSearchController::class, 'index'])
    ->name('global.search');



// ==================================================
// AUTHENTICATION
// ==================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==================================================
// CUSTOMER PAGES - LOGIN REQUIRED
// ==================================================

Route::middleware('auth')->group(function () {

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart');

    Route::get('/cart/data', [CartController::class, 'data'])
        ->name('cart.data');

    Route::post('/cart/items', [CartController::class, 'store'])
        ->name('cart.items.store');

    Route::patch('/cart/items/{id}', [CartController::class, 'update'])
        ->name('cart.items.update');

    Route::delete('/cart/items/{id}', [CartController::class, 'destroy'])
        ->name('cart.items.destroy');

    Route::delete('/cart', [CartController::class, 'clear'])
        ->name('cart.clear');

    Route::view('/wishlist', 'wishlist.index')->name('wishlist');

    Route::view('/compare', 'compare.index')->name('compare');

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])
        ->name('checkout.success');

    Route::get('/account', [ProfileController::class, 'show'])
        ->name('account');

    Route::get('/account/edit', [ProfileController::class, 'edit'])
        ->name('account.edit');

    Route::put('/account', [ProfileController::class, 'update'])
        ->name('account.update');

    Route::post('/product/{product}/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');

    // CUSTOMER PAYMENT PROOF

    Route::get('/payments/{paymentId}/qris', [
        PaymentController::class,
        'customerQrImage',
    ])->whereNumber('paymentId')
        ->name('payment.customer.qris');

    Route::post('/payments/{reference}/proof', [
        PaymentController::class,
        'uploadProof',
    ])->name('payment.customer.proof.upload');
});


// ==================================================
// PRODUCT DETAIL
// ==================================================

Route::get('/product/{slug}', [ProductDetailController::class, 'show'])
    ->name('product.show');


// ==================================================
// STORE PAGE
// ==================================================

Route::get('/store/{slug}', function ($slug) {

    $store = \Illuminate\Support\Facades\DB::table('stores')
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
        ->where('stores.slug', $slug)
        ->where('stores.status', 'active')
        ->first();

    abort_if(!$store, 404);

    $storeProducts = \Illuminate\Support\Facades\DB::table('products')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->where('products.store_id', $store->id)
        ->where('products.status', 'active')
        ->select('products.*', 'brands.name as brand')
        ->orderByDesc('products.created_at')
        ->get()
        ->map(function ($product) {
            $product->sold = $product->sold_count ?? 0;

            return $product;
        });

    return view('stores.show', compact('store', 'storeProducts'));
})->name('store.show');


// ==================================================
// ADMIN AUTHENTICATION
// ==================================================

Route::get('/akses-admin-dewish', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/akses-admin-dewish', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.logout');


// ==================================================
// ADMIN PANEL
// ==================================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/seller-applications', [SellerApplicationController::class, 'index'])
            ->name('seller-applications.index');

        Route::patch('/seller-applications/{application}/approve', [SellerApplicationController::class, 'approve'])
            ->name('seller-applications.approve');

        Route::patch('/seller-applications/{application}/reject', [SellerApplicationController::class, 'reject'])
            ->name('seller-applications.reject');

        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

        Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])
            ->name('products.toggle-status');

        Route::get('/ingredients', [IngredientManagementController::class, 'index'])
            ->name('ingredients.index');

        Route::get('/ingredients/create', [IngredientManagementController::class, 'create'])
            ->name('ingredients.create');

        Route::post('/ingredients', [IngredientManagementController::class, 'store'])
            ->name('ingredients.store');

        Route::get('/ingredients/{ingredient}/edit', [IngredientManagementController::class, 'edit'])
            ->name('ingredients.edit');

        Route::put('/ingredients/{ingredient}', [IngredientManagementController::class, 'update'])
            ->name('ingredients.update');

        Route::delete('/ingredients/{ingredient}', [IngredientManagementController::class, 'destroy'])
            ->name('ingredients.destroy');

        Route::get('/seller-applications/{application}/document/{document}', [
            SellerApplicationController::class,
            'document',
        ])->name('seller-applications.document');

        Route::get('/stores', [StoreManagementController::class, 'index'])
            ->name('stores.index');

        Route::get('/stores/{store}', [StoreManagementController::class, 'show'])
            ->name('stores.show');

        Route::patch('/stores/{store}/toggle-status', [StoreManagementController::class, 'toggleStatus'])
            ->name('stores.toggle-status');

        Route::get('/orders', [OrderMonitoringController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [OrderMonitoringController::class, 'show'])
            ->name('orders.show');

        Route::get('/reports', [AdminSupportTicketController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{ticket}', [AdminSupportTicketController::class, 'show'])
            ->name('reports.show');

        Route::post('/reports/{ticket}/reply', [AdminSupportTicketController::class, 'reply'])
            ->name('reports.reply');

        Route::patch('/reports/{ticket}/status', [AdminSupportTicketController::class, 'updateStatus'])
            ->name('reports.update-status');

        Route::get('/promotions', [PromotionController::class, 'index'])
            ->name('promotions.index');

        Route::get('/promotions/create', [PromotionController::class, 'create'])
            ->name('promotions.create');

        Route::post('/promotions', [PromotionController::class, 'store'])
            ->name('promotions.store');

        Route::get('/promotions/{campaign}/edit', [PromotionController::class, 'edit'])
            ->name('promotions.edit');

        Route::put('/promotions/{campaign}', [PromotionController::class, 'update'])
            ->name('promotions.update');

        Route::delete('/promotions/{campaign}', [PromotionController::class, 'destroy'])
            ->name('promotions.destroy');

        // DATABASE BACKUP & RESTORE
        Route::get('/backups', [\App\Http\Controllers\Admin\DatabaseBackupController::class, 'index'])
            ->name('backups.index');

        Route::post('/backups', [\App\Http\Controllers\Admin\DatabaseBackupController::class, 'store'])
            ->name('backups.store');

        Route::get('/backups/{filename}/download', [\App\Http\Controllers\Admin\DatabaseBackupController::class, 'download'])
            ->name('backups.download');

        Route::delete('/backups/{filename}', [\App\Http\Controllers\Admin\DatabaseBackupController::class, 'destroy'])
            ->name('backups.destroy');

        Route::post('/backups/{filename}/restore', [\App\Http\Controllers\Admin\DatabaseBackupController::class, 'restore'])
            ->name('backups.restore');
    });

// SELLER APPLICATION

Route::middleware('auth')->group(function () {
    Route::get('/seller/apply', [UserSellerApplicationController::class, 'create'])
        ->name('seller.apply');

    Route::post('/seller/apply', [UserSellerApplicationController::class, 'store'])
        ->name('seller.apply.store');
});

// ==================================================
// SELLER CENTER
// ==================================================

Route::middleware(['auth', 'role:seller'])
    ->prefix('seller-center')
    ->name('seller.')
    ->group(function () {

        // Dashboard
        Route::get('/', [SellerDashboardController::class, 'index'])
            ->name('dashboard');

        // Seller Profile
        Route::get('/profile', [SellerProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [SellerProfileController::class, 'update'])
            ->name('profile.update');

        // My Products
        Route::get('/products', [SellerProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/create', [SellerProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [SellerProductController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{product}/edit', [SellerProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [SellerProductController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{product}', [SellerProductController::class, 'destroy'])
            ->name('products.destroy');

        // payment methods
        Route::get('/payment-methods', [
            StorePaymentMethodController::class,
            'index'
        ])->name('payment-methods.index');

        Route::post('/payment-methods', [
            StorePaymentMethodController::class,
            'store'
        ])->name('payment-methods.store');

        Route::put('/payment-methods/{paymentMethod}', [
            StorePaymentMethodController::class,
            'update'
        ])->name('payment-methods.update');

        Route::patch('/payment-methods/{paymentMethod}/toggle', [
            StorePaymentMethodController::class,
            'toggle'
        ])->name('payment-methods.toggle');

        Route::delete('/payment-methods/{paymentMethod}', [
            StorePaymentMethodController::class,
            'destroy'
        ])->name('payment-methods.destroy');

        Route::get(
            '/payment-methods/{paymentMethod}/qr-image',
            [StorePaymentMethodController::class, 'showQrImage']
        )->name('payment-methods.qr-image');

        // PAYMENT VERIFICATION
        Route::get('/payments', [PaymentController::class, 'sellerIndex'])
            ->name('payments.index');

        Route::get('/payments/{paymentId}', [PaymentController::class, 'sellerShow'])
            ->name('payments.show');

        Route::post('/payments/{paymentId}/approve', [PaymentController::class, 'approve'])
            ->name('payments.approve');

        Route::post('/payments/{paymentId}/reject', [PaymentController::class, 'reject'])
            ->name('payments.reject');

        // SELLER ORDERS
        Route::get('/orders', [SellerOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{sellerOrderId}', [SellerOrderController::class, 'show'])
            ->whereNumber('sellerOrderId')
            ->name('orders.show');

        Route::patch('/orders/{sellerOrderId}/ship', [SellerOrderController::class, 'ship'])
            ->whereNumber('sellerOrderId')
            ->name('orders.ship');
    });

// customer service routes
Route::middleware('auth')->prefix('customer-service')->name('support.')->group(function () {
    Route::get('/', [SupportTicketController::class, 'index'])->name('index');
    Route::get('/create', [SupportTicketController::class, 'create'])->name('create');
    Route::post('/', [SupportTicketController::class, 'store'])->name('store');
    Route::get('/{ticket}', [SupportTicketController::class, 'show'])->name('show');
    Route::post('/{ticket}/reply', [SupportTicketController::class, 'reply'])->name('reply');
});


// SAVED ADDRESSES
Route::middleware('auth')
    ->prefix('account')
    ->name('account.')
    ->group(function () {
        Route::get('/addresses', [AddressController::class, 'index'])
            ->name('addresses.index');

        Route::post('/addresses', [AddressController::class, 'store'])
            ->name('addresses.store');

        Route::put('/addresses/{id}', [AddressController::class, 'update'])
            ->name('addresses.update');

        Route::delete('/addresses/{id}', [AddressController::class, 'destroy'])
            ->name('addresses.destroy');
    });
