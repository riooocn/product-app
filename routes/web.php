<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('/products/sync', [ProductController::class, 'sync'])->name('products.sync');
Route::resource('products', ProductController::class);
