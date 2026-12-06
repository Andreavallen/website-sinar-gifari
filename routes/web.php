<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Models\HeroSlide;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\OrderController as AdminOrder;

// ==================== PUBLIC ROUTES ====================

// Landing page / Home
Route::get('/', function () {
    $products = \App\Models\Product::where('is_active', true)->orderBy('created_at', 'desc')->limit(8)->get();
    $categories = \App\Models\Category::all();
    $heroSlides = HeroSlide::active()->orderBy('position')->get();

    return view('index', compact('products', 'categories', 'heroSlides'));
})->name('home');

// Halaman tentang toko (store profile)
Route::get('/tentang', function () {
    return view('about');
})->name('about');

// Product Routes
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('products.show');

// Category Routes
Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/kategori/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// ==================== USER ROUTES (Protected) ====================

Route::middleware('auth')->group(function () {
    // Cart Routes
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');

    // Order Routes
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan/{order}/pembayaran', [OrderController::class, 'payment'])->name('orders.payment');
    Route::post('/pesanan/{order}/pembayaran', [OrderController::class, 'processPayment'])->name('orders.processPayment');

    // User Profile Routes
    Route::get('/profil', [UserController::class, 'profile'])->name('users.profile');
    Route::patch('/profil', [UserController::class, 'updateProfile'])->name('users.updateProfile');
    Route::patch('/profil/password', [UserController::class, 'updatePassword'])->name('users.updatePassword');
});

// ==================== ADMIN ROUTES (Protected) ====================

Route::middleware('auth', 'admin')->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

    // Admin Category CRUD
    Route::resource('kategori', \App\Http\Controllers\Admin\CategoryController::class)
        ->parameters(['kategori' => 'category'])
        ->names('categories');

    // Admin Product CRUD
    Route::resource('produk', \App\Http\Controllers\Admin\ProductController::class)
        ->parameters(['produk' => 'product'])
        ->names('products');

    // Admin Order Management
    Route::get('pesanan', [AdminOrder::class, 'index'])->name('orders.index');
    Route::get('pesanan/{order}', [AdminOrder::class, 'show'])->name('orders.show');
    Route::patch('pesanan/{order}/status/{status}', [AdminOrder::class, 'updateStatus'])->name('orders.updateStatus');

    // Admin Hero Slides
    Route::resource('hero-slides', \App\Http\Controllers\Admin\HeroSlideController::class)->names('hero-slides');
});

// ==================== AUTHENTICATION ROUTES ====================
// Login, Register, Logout sudah disediakan oleh Laravel Breeze/Sanctum
// Routes ini diimpor dari vendor/laravel/breeze atau paket auth lainnya
require __DIR__.'/auth.php';

