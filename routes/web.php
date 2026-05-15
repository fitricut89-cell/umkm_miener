<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/


// =====================================================
// LANDING PAGE
// =====================================================

Route::get('/', function () {
    return view('landing');
})->name('landing');


// =====================================================
// CSRF TOKEN
// =====================================================

Route::get('/csrf-token', function () {
    return response()->json([
        'token' => csrf_token()
    ]);
})->name('csrf.token');


// =====================================================
// AUTH
// =====================================================

// Login
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);

// Logout
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])
    ->name('logout');

// Register Customer
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);


// =====================================================
// CUSTOMER LOGIN REDIRECT
// =====================================================

Route::get('/customer/login', function () {
    return redirect()->route('login');
});


// =====================================================
// KATALOG CUSTOMER (PUBLIC)
// =====================================================

Route::get('/katalog', [App\Http\Controllers\KatalogController::class, 'index'])
    ->name('katalog.index');


// =====================================================
// CUSTOMER DASHBOARD
// =====================================================

Route::middleware(['auth'])->group(function () {

    Route::get('/customer/dashboard', [App\Http\Controllers\KatalogController::class, 'dashboard'])
        ->name('customer.dashboard');

});


// =====================================================
// CUSTOMER CART / PESANAN
// =====================================================

Route::middleware(['auth'])->group(function () {

    Route::match(['get', 'post'], '/cart/add/{product}', [App\Http\Controllers\CartController::class, 'add'])
        ->name('cart.add');

    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/update/{product}', [App\Http\Controllers\CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/remove/{product}', [App\Http\Controllers\CartController::class, 'remove'])
        ->name('cart.remove');

    Route::get('/checkout', [App\Http\Controllers\CartController::class, 'checkout'])
        ->name('checkout.index');

    Route::post('/checkout/confirm', [App\Http\Controllers\CartController::class, 'confirm'])
        ->name('checkout.confirm');

    Route::get('/payment/confirmation', [App\Http\Controllers\CartController::class, 'payment'])
        ->name('payment.confirmation');

    Route::post('/payment/process', [App\Http\Controllers\CartController::class, 'processPayment'])
        ->name('payment.process');

});


// =====================================================
// DASHBOARD ADMIN
// =====================================================

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
        ->name('dashboard');


    // =====================================================
    // CATEGORIES - OWNER ONLY
    // =====================================================

    Route::middleware(['role:owner'])->group(function () {

        Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])
            ->name('categories.index');

        Route::get('/categories/create', [App\Http\Controllers\CategoryController::class, 'create'])
            ->name('categories.create');

        Route::post('/categories', [App\Http\Controllers\CategoryController::class, 'store'])
            ->name('categories.store');

        Route::get('/categories/{category}/edit', [App\Http\Controllers\CategoryController::class, 'edit'])
            ->name('categories.edit');

        Route::put('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'destroy'])
            ->name('categories.destroy');

    });


    // =====================================================
    // PRODUCTS - OWNER ONLY
    // =====================================================

    Route::middleware(['role:owner'])->group(function () {

        Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/create', [App\Http\Controllers\ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [App\Http\Controllers\ProductController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{product}/edit', [App\Http\Controllers\ProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [App\Http\Controllers\ProductController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{product}', [App\Http\Controllers\ProductController::class, 'destroy'])
            ->name('products.destroy');

        Route::put('/products/{product}/stock', [App\Http\Controllers\ProductController::class, 'adjustStock'])
            ->name('products.stock');

    });


    // =====================================================
    // POS - OWNER ONLY
    // =====================================================

    Route::middleware(['role:owner'])->group(function () {

        Route::get('/pos', [App\Http\Controllers\POSController::class, 'index'])
            ->name('pos.index');

        Route::get('/pos/search', [App\Http\Controllers\POSController::class, 'searchProducts'])
            ->name('pos.search');

        Route::post('/pos/checkout', [App\Http\Controllers\POSController::class, 'checkout'])
            ->name('pos.checkout');

        Route::get('/pos/receipt/{id}', [App\Http\Controllers\POSController::class, 'receipt'])
            ->name('pos.receipt');

    });


    // =====================================================
    // REPORTS - OWNER ONLY
    // =====================================================

    Route::middleware(['role:owner'])->group(function () {

        Route::get('/reports/sales', [App\Http\Controllers\ReportController::class, 'sales'])
            ->name('reports.sales');

        Route::get('/reports/daily', [App\Http\Controllers\ReportController::class, 'daily'])
            ->name('reports.daily');

    });


    // =====================================================
    // USERS - OWNER ONLY
    // =====================================================

    Route::middleware(['role:owner'])->group(function () {

        Route::get('/users', [App\Http\Controllers\UsersController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [App\Http\Controllers\UsersController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [App\Http\Controllers\UsersController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user}/edit', [App\Http\Controllers\UsersController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [App\Http\Controllers\UsersController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [App\Http\Controllers\UsersController::class, 'destroy'])
            ->name('users.destroy');

    });

});


// =====================================================
// OWNER MODULES ONLY
// =====================================================

Route::middleware(['auth', 'role:owner'])->group(function () {

    // =====================================================
    // PROMOTIONS
    // =====================================================

    Route::get('/promotions', [App\Http\Controllers\PromotionsController::class, 'index'])
        ->name('promotions.index');

    Route::get('/promotions/create', [App\Http\Controllers\PromotionsController::class, 'create'])
        ->name('promotions.create');

    Route::post('/promotions', [App\Http\Controllers\PromotionsController::class, 'store'])
        ->name('promotions.store');

    Route::get('/promotions/{promotion}/edit', [App\Http\Controllers\PromotionsController::class, 'edit'])
        ->name('promotions.edit');

    Route::put('/promotions/{promotion}', [App\Http\Controllers\PromotionsController::class, 'update'])
        ->name('promotions.update');

    Route::post('/promotions/{promotion}/toggle', [App\Http\Controllers\PromotionsController::class, 'toggle'])
        ->name('promotions.toggle');

    Route::delete('/promotions/{promotion}', [App\Http\Controllers\PromotionsController::class, 'destroy'])
        ->name('promotions.destroy');

});


// =====================================================
// MIDTRANS + PROMOTIONS
// =====================================================

Route::post('/promotions/apply', [App\Http\Controllers\PromotionsController::class, 'apply'])
    ->middleware('auth')
    ->name('promotions.apply');


// =====================================================
// OWNER ORDERS
// =====================================================

Route::middleware(['auth', 'role:owner'])->group(function () {

    Route::get('/owner/orders', [App\Http\Controllers\OrderController::class, 'index'])
        ->name('owner.orders.index');

    Route::get('/owner/orders/{order}', [App\Http\Controllers\OrderController::class, 'show'])
        ->name('owner.orders.show');

    Route::post('/owner/orders/{order}/confirm', [App\Http\Controllers\OrderController::class, 'confirm'])
        ->name('owner.orders.confirm');

    Route::put('/owner/orders/{order}/cancel', [App\Http\Controllers\OrderController::class, 'cancel'])
        ->name('owner.orders.cancel');

});

