<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderHistoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Admin\DriverManagementController;
use App\Http\Controllers\Driver\DriverDashboardController;
use App\Http\Controllers\Driver\DeliveryController;
use App\Http\Controllers\Driver\LocationController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WebhookController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Menu browsing (public)
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('menu.show');
Route::get('/category/{slug}', [MenuController::class, 'category'])->name('menu.category');

// Authentication Routes (Laravel Breeze)
require __DIR__.'/auth.php';

// Customer Routes
Route::middleware(['auth', 'customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    
    // Cart
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    
    // Order History
    Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderHistoryController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderHistoryController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/review', [OrderHistoryController::class, 'review'])->name('orders.review');
    
    // Tracking
    Route::get('/track/{order}', [TrackingController::class, 'show'])->name('tracking.show');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Products Management
    Route::resource('products', AdminProductController::class);
    Route::post('/products/{product}/toggle-availability', [AdminProductController::class, 'toggleAvailability'])->name('products.toggle-availability');
    
    // Categories Management
    Route::resource('categories', AdminCategoryController::class);
    
    // Orders Management
    Route::get('/orders', [OrderManagementController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderManagementController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderManagementController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/assign-driver', [OrderManagementController::class, 'assignDriver'])->name('orders.assign-driver');
    
    // Drivers Management
    Route::resource('drivers', DriverManagementController::class);
    Route::post('/drivers/{driver}/toggle-status', [DriverManagementController::class, 'toggleStatus'])->name('drivers.toggle-status');
});

// Driver Routes
Route::middleware(['auth', 'driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/dashboard', [DriverDashboardController::class, 'index'])->name('dashboard');
    
    // Deliveries
    Route::get('/deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
    Route::get('/deliveries/{order}', [DeliveryController::class, 'show'])->name('deliveries.show');
    Route::post('/deliveries/{order}/start', [DeliveryController::class, 'start'])->name('deliveries.start');
    Route::post('/deliveries/{order}/complete', [DeliveryController::class, 'complete'])->name('deliveries.complete');
    
    // Location update
    Route::post('/location/update', [LocationController::class, 'update'])->name('location.update');
    Route::post('/status/toggle', [DriverDashboardController::class, 'toggleStatus'])->name('status.toggle');
});

// Payment Routes
Route::post('/payment/create-transaction', [PaymentController::class, 'createTransaction'])->name('payment.create');
Route::get('/payment/{order}', [PaymentController::class, 'show'])->name('payment.show');

// Webhook Route (Midtrans callback)
Route::post('/webhook/midtrans', [WebhookController::class, 'midtrans'])->name('webhook.midtrans');
