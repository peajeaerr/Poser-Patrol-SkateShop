<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;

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
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Auth Routes (Login & Register - Khusus yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout (Harus dalam keadaan login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// -------------------------------------------------------------
// 2. CUSTOMER ROUTES (Harus Login sebagai User/Customer)
// -------------------------------------------------------------
Route::middleware('auth')->group(function () {
    // Fitur Keranjang Belanja
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::get('/buy-now/{id}', [CartController::class, 'buyNow'])->name('cart.buyNow');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    
    // Fitur Checkout & Riwayat Pesanan
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/my-orders', [CartController::class, 'myOrders'])->name('orders.index');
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
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/reports/pdf', [AdminController::class, 'exportPdf'])->name('admin.reports.pdf');
    
    // Management CRUD Produk Khusus Admin
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});