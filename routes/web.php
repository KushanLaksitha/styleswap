<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SwapController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SwapController as AdminSwapController;

// ─── Public Routes ────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');

// Products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products/{product}/review', [ProductController::class, 'review'])
    ->name('products.review')->middleware('auth');

// Auth routes (Breeze)
require __DIR__.'/auth.php';

// ─── Authenticated User Routes ────────────────────────────────
Route::middleware(['auth'])->group(function () {
    // User Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/my/orders', [UserDashboardController::class, 'orders'])->name('user.orders');
    Route::get('/my/orders/{order}', [UserDashboardController::class, 'orderShow'])->name('user.order.show');
    Route::get('/my/products', [UserDashboardController::class, 'products'])->name('user.products');
    Route::delete('/my/products/{product}', [UserDashboardController::class, 'productDelete'])->name('user.product.delete');
    Route::get('/my/swaps', [UserDashboardController::class, 'swaps'])->name('user.swaps');
    Route::get('/my/wishlist', [UserDashboardController::class, 'wishlist'])->name('user.wishlist');
    Route::post('/wishlist/{product}', [UserDashboardController::class, 'toggleWishlist'])->name('wishlist.toggle');
    Route::get('/my/profile', [UserDashboardController::class, 'profile'])->name('user.profile');
    Route::post('/my/profile', [UserDashboardController::class, 'updateProfile'])->name('user.profile.update');

    // Sell / Upload Product
    Route::get('/sell', [ProductController::class, 'create'])->name('products.create');
    Route::post('/sell', [ProductController::class, 'store'])->name('products.store');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/checkout', [CartController::class, 'placeOrder'])->name('cart.order');

    // Swap
    Route::get('/swap', [SwapController::class, 'index'])->name('swap.index');
    Route::get('/swap/request/{product}', [SwapController::class, 'requestForm'])->name('swap.request.form');
    Route::post('/swap/request/{product}', [SwapController::class, 'sendRequest'])->name('swap.request.send');
    Route::patch('/swap/{swapRequest}/cancel', [SwapController::class, 'cancel'])->name('swap.cancel');
});

// ─── Admin Routes ─────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.status');
    Route::patch('/users/{user}/verify-seller', [UserController::class, 'verifySeller'])->name('users.verify-seller');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Products
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::patch('/products/{product}/approve', [AdminProductController::class, 'approve'])->name('products.approve');
    Route::patch('/products/{product}/reject', [AdminProductController::class, 'reject'])->name('products.reject');
    Route::patch('/products/{product}/featured', [AdminProductController::class, 'toggleFeatured'])->name('products.featured');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    // Categories
    Route::get('/categories', [AdminProductController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminProductController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminProductController::class, 'deleteCategory'])->name('categories.destroy');

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    // Swaps
    Route::get('/swaps', [AdminSwapController::class, 'index'])->name('swaps.index');
    Route::patch('/swaps/{swapRequest}/approve', [AdminSwapController::class, 'approve'])->name('swaps.approve');
    Route::patch('/swaps/{swapRequest}/reject', [AdminSwapController::class, 'reject'])->name('swaps.reject');
    Route::patch('/swaps/{swapRequest}/complete', [AdminSwapController::class, 'complete'])->name('swaps.complete');
});
