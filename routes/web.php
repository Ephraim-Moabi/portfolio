<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index']);

Route::get('/create-product', function () {
    return view('create-product');
});

Route::resource('products', ProductController::class)->names([
    'index' => 'web.products.index',
    'create' => 'web.products.create',
    'store' => 'web.products.store',
    'show' => 'web.products.show',
    'edit' => 'web.products.edit',
    'update' => 'web.products.update',
    'destroy' => 'web.products.destroy',
]);
