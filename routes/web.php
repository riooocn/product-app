<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('/products/sync', [ProductController::class, 'sync'])->name('products.sync');
Route::resource('products', ProductController::class);

// Secret route for migrating database on shared hosting
Route::get('/rahasia-migrate-db', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--force' => true]);
    return 'Database MySQL berhasil di-migrate dari 0!';
});
