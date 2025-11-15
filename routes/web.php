<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesController;

Route::redirect('/', '/products');

Route::middleware(['auth', 'verified'])->group(function () {

    // Route::get('/dashboard', fn() => redirect()->route('products.index'))->name('dashboard');
   
    Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

    Route::resource('products', ProductController::class);
});

require __DIR__.'/auth.php';
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\SaleController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', fn() => redirect()->route('products.index'))->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::resource('sales', SaleController::class)->only(['index','create','store']);
    Route::get('/sales/{sale}/edit', [SalesController::class, 'edit'])->name('sales.edit');

});

use App\Http\Controllers\CustomerController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('sales', SaleController::class)->only(['index','create','store']);
    Route::resource('customers', CustomerController::class);
});

use App\Http\Controllers\ReportController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// use App\Http\Controllers\ProductLogController;

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('/product-logs', [ProductLogController::class, 'index'])->name('product_logs.index');
// });

use App\Http\Controllers\ProductLogController;

Route::middleware(['auth'])->group(function () {
    Route::get('/product-logs', [ProductLogController::class, 'index'])->name('product_logs.index');
});
