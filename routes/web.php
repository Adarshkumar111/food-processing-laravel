<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BuyerController;

// ==========================================
// PUBLIC / AUTH ROUTES
// ==========================================
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// AUTHENTICATED ROUTES (All Roles)
// ==========================================
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ------------------------------------------
    // SUPPLIER ROUTES
    // ------------------------------------------
    Route::middleware('role:supplier')->prefix('supplier')->group(function () {
        Route::get('/materials', [SupplierController::class, 'index'])->name('supplier.materials');
        Route::post('/materials', [SupplierController::class, 'store'])->name('supplier.materials.store');
        Route::post('/materials/update', [SupplierController::class, 'updateQuantity'])->name('supplier.materials.update');
    });

    // ------------------------------------------
    // ADMIN ROUTES
    // ------------------------------------------
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        // Food Processing
        Route::get('/processing', [AdminController::class, 'showProcessing'])->name('admin.processing');
        Route::post('/processing', [AdminController::class, 'processMaterial'])->name('admin.processing.run');

        // Product Management
        Route::get('/products', [AdminController::class, 'showProducts'])->name('admin.products');
        Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
        Route::post('/products/update', [AdminController::class, 'updateProduct'])->name('admin.products.update');
        Route::post('/products/delete', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');

        // Order Management
        Route::get('/orders', [AdminController::class, 'showOrders'])->name('admin.orders');
        Route::post('/orders/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
    });

    // ------------------------------------------
    // BUYER ROUTES
    // ------------------------------------------
    Route::middleware('role:buyer')->prefix('buyer')->group(function () {
        Route::get('/products', [BuyerController::class, 'showShop'])->name('buyer.products');
        Route::post('/orders/place', [BuyerController::class, 'placeOrder'])->name('buyer.orders.place');
        Route::get('/orders', [BuyerController::class, 'showOrderHistory'])->name('buyer.orders');
    });
});
