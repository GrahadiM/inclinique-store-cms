<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    // return view('welcome');
    return redirect()->route('login');
});

Auth::routes([
    'login' => true,
    'register' => true,
    'reset' => false,
    'verify' => false,
    'confirm' => false,
]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    // Admin routes group
    Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Categories resource
        Route::resource('categories', CategoryController::class);
        Route::post('categories/bulk-update', [CategoryController::class, 'bulkUpdate'])->name('categories.bulk-update');
        Route::post('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
        Route::get('/categories/{category}/stats', [CategoryController::class, 'stats'])->name('categories.stats');
        Route::get('/categories/{category}/export', [CategoryController::class, 'export'])->name('categories.export');

        // Products resource
        Route::resource('products', ProductController::class);
        Route::post('products/bulk-update', [ProductController::class, 'bulkUpdate'])->name('products.bulk-update');
        Route::get('products/export', [ProductController::class, 'export'])->name('products.export');

        // Additional routes
        Route::get('/profile', function () {
            return view('admin.profile');
        })->name('profile');
    });
});
