<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\BrandManagementController;

// Public routes
Route::get('/', [BrandController::class, 'index'])->name('home');

Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
Route::get('/brands/{brand}', [BrandController::class, 'show'])->name('brands.show');

// Authentication routes
Auth::routes();

// Dashboard routes (protected by auth middleware)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin brand management routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('brands', BrandManagementController::class);
    });
});

// Legacy route for Laravel UI
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
