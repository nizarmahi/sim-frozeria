<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('products', ProductController::class);
Route::post('/products/{product}/stock-in', [ProductController::class, 'stockIn'])->name('products.stock-in');
Route::resource('categories', CategoryController::class);

Route::get('/bantuan', function () {
    return view('help');
})->name('help');
