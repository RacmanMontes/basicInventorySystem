<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});



Route::resource('products', ProductController::class);
Route::get('/', [ProductController::class, 'index']);
Route::resource('products', ProductController::class);
Route::post('products/{product}/dispense', [ProductController::class, 'dispense'])->name('products.dispense');
Route::post('/products/{product}/add', [App\Http\Controllers\ProductController::class, 'addStock'])->name('products.add');
