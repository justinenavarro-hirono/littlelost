<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Storefront
Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::get('/product/{product}', [StoreController::class, 'show'])->name('store.show');

// Admin CRUD
Route::post('/admin/categories', [ProductController::class, 'storeCategory'])->name('categories.store');
Route::resource('admin/products', ProductController::class)
    ->except(['create', 'show'])
    ->names('products');
