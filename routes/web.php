<?php

use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/tentang', [ShopController::class, 'about'])->name('about');
Route::get('/produk', [ShopController::class, 'products'])->name('products.index');

require __DIR__.'/admin.php';