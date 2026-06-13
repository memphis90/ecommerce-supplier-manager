<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('docs', DocsController::class)->name('docs');

    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])->name('suppliers.show');
    Route::post('/suppliers/{supplier}/products', [SupplierController::class, 'attachProduct'])->name('suppliers.attach-product');
    Route::delete('/suppliers/{supplier}/products/{product}', [SupplierController::class, 'detachProduct'])->name('suppliers.detach-product');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::patch('/products/{product}/supplier', [ProductController::class, 'switchSupplier'])->name('products.switch-supplier');
    Route::delete('/products/{product}/suppliers/{supplier}', [ProductController::class, 'detachSupplier'])->name('products.detach-supplier');

});

require __DIR__.'/settings.php';
