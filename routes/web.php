<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PerfumeController as AdminPerfumeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerfumeController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [PerfumeController::class, 'home'])->name('home');
Route::get('/profile', [PerfumeController::class, 'profile'])->name('profile');
Route::get('/about', [PerfumeController::class, 'about'])->name('about');
Route::get('/produk', [PerfumeController::class, 'produk'])->name('produk');
Route::get('/produk/{id}', [PerfumeController::class, 'show'])->name('produk.detail');

// Autentikasi Manual
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin (Terlindungi Middleware)
Route::middleware([\App\Http\Middleware\AdminAuth::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('produk', AdminPerfumeController::class);
        Route::get('/laporan/produk/pdf', [AdminPerfumeController::class, 'exportPdf'])->name('laporan.produk.pdf');
        Route::resource('articles', ArticleController::class);

        Route::get('/company-profile', [CompanyProfileController::class, 'edit'])->name('company-profile.edit');
        Route::put('/company-profile', [CompanyProfileController::class, 'update'])->name('company-profile.update');

        Route::resource('galleries', GalleryController::class)->except(['show']);
    });