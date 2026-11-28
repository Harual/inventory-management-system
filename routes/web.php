<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;

// Homepage
Route::redirect('/', '/login');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Protected Routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Category Routes
    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    // Supplier Routes
    Route::resource('suppliers', SupplierController::class)
        ->except(['show']);

    // Product Routes
    Route::resource('products', ProductController::class)
        ->except(['show']);

    // Stock Transaction Routes
    Route::get('/stock-transactions', [StockTransactionController::class, 'index'])
        ->name('stock-transactions.index');

    Route::get('/stock-transactions/create', [StockTransactionController::class, 'create'])
        ->name('stock-transactions.create');

    Route::post('/stock-transactions', [StockTransactionController::class, 'store'])
        ->name('stock-transactions.store');
});
