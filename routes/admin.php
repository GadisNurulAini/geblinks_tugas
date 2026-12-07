<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.process');


Route::redirect('/admin/login', '/login');

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware(AdminAuth::class)->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', ProductController::class)->except('show');
        Route::get('report/products', [ReportController::class, 'products'])->name('report.products');

        Route::get('galleries', [GalleryController::class, 'index'])->name('galleries.index');
        Route::get('profile', [CompanyProfileController::class, 'index'])->name('profile.index');
    });
});