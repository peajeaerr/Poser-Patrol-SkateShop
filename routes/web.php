<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\BuilderController;
use App\Http\Controllers\AccountController;

/*
|--------------------------------------------------------------------------
| Web Routes - Poser Patrol Skateshop
|--------------------------------------------------------------------------
*/

// Redirect halaman utama langsung ke katalog produk
Route::get('/', function () {
    return redirect()->route('products.index');
});

// -------------------------------------------------------------
// 1. GUEST & PUBLIC ROUTES (Bisa diakses siapa saja)
// -------------------------------------------------------------
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->whereNumber('id')->name('products.show');

// Halaman toko fisik (seperti /shops/london di referensi)
Route::get('/brands', [ProductController::class, 'brands'])->name('brands');
Route::get('/build', [BuilderController::class, 'index'])->name('builder');
Route::get('/build/parts/{part}', [BuilderController::class, 'parts'])->name('builder.parts');
Route::get('/build/login', [BuilderController::class, 'loginThenBuild'])->name('builder.login');
Route::get('/shipping/estimate', [ShippingController::class, 'estimate'])->name('shipping.estimate');
Route::get('/support', [SupportController::class, 'index'])->name('support');
Route::match(['get', 'post'], '/track', [SupportController::class, 'track'])->middleware('throttle:20,1')->name('track');
Route::post('/mailing-list', [SupportController::class, 'subscribe'])->name('mailing.subscribe');
Route::get('/shops', [ShopController::class, 'index'])->name('shops.index');
Route::get('/shops/{slug}', [ShopController::class, 'show'])->name('shops.show');

// Auth Routes (Login & Register - Khusus yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Lupa & reset password
    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logout (Harus dalam keadaan login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// -------------------------------------------------------------
// 2. CUSTOMER ROUTES (Harus Login sebagai User/Customer)
// -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    // Fitur Keranjang Belanja
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/build/add', [BuilderController::class, 'add'])->name('builder.add');

    // Akun Saya (profil, buku alamat, password) - seperti marketplace
    Route::prefix('account')->group(function () {
        Route::get('/', fn () => redirect()->route('account.profile'))->name('account.index');
        Route::get('/profile', [AccountController::class, 'profile'])->name('account.profile');
        Route::put('/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
        Route::get('/addresses', [AccountController::class, 'addresses'])->name('account.addresses');
        Route::post('/addresses', [AccountController::class, 'storeAddress'])->name('account.addresses.store');
        Route::put('/addresses/{id}', [AccountController::class, 'updateAddress'])->whereNumber('id')->name('account.addresses.update');
        Route::delete('/addresses/{id}', [AccountController::class, 'destroyAddress'])->whereNumber('id')->name('account.addresses.destroy');
        Route::post('/addresses/{id}/default', [AccountController::class, 'defaultAddress'])->whereNumber('id')->name('account.addresses.default');
        Route::get('/password', [AccountController::class, 'password'])->name('account.password');
        Route::put('/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
    });
    Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
    Route::post('/buy-now/{id}', [CartController::class, 'buyNow'])->name('cart.buyNow');
    Route::post('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
    
    // Fitur Checkout & Riwayat Pesanan
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/my-orders', [CartController::class, 'myOrders'])->name('orders.index');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{id}', [WishlistController::class, 'toggle'])->whereNumber('id')->name('wishlist.toggle');
    Route::post('/products/{id}/reviews', [ReviewController::class, 'store'])->whereNumber('id')->name('reviews.store');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->whereNumber('id')->name('reviews.destroy');
    Route::get('/my-orders/{id}', [CartController::class, 'showOrder'])->whereNumber('id')->name('orders.show');
    Route::post('/my-orders/{id}/cancel', [CartController::class, 'cancelOrder'])->whereNumber('id')->name('orders.cancel');
    Route::post('/my-orders/{id}/proof', [CartController::class, 'uploadProof'])->whereNumber('id')->name('orders.proof');
});

// -------------------------------------------------------------
// 3. ADMIN PANEL ROUTES (Khusus Role Admin)
// -------------------------------------------------------------
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Kelola Pesanan & Laporan Penjualan
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.updateStatus');
    Route::post('/orders/{id}/events', [AdminController::class, 'addOrderEvent'])->name('admin.orders.addEvent');
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/reports/pdf', [AdminController::class, 'exportPdf'])->name('admin.reports.pdf');
    Route::get('/reports/csv', [AdminController::class, 'exportCsv'])->name('admin.reports.csv');
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/import', [AdminController::class, 'importForm'])->name('admin.products.import');
    Route::post('/products/import', [AdminController::class, 'importStore'])->name('admin.products.import.store');
    Route::get('/products/import/template', [AdminController::class, 'importTemplate'])->name('admin.products.template');
    
    // Management CRUD Produk Khusus Admin
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});