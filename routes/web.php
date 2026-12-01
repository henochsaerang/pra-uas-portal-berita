<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

// ================= HALAMAN PENGUNJUNG (FRONT END) =================
Route::get('/', [NewsController::class, 'home'])->name('home');
Route::get('/berita/{post:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/kategori/{category:slug}', [NewsController::class, 'category'])->name('news.category');

// ================= LOGIN ADMIN =================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ================= HALAMAN ADMIN =================
// Wajib login (auth) DAN memiliki role admin (role:admin)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD kategori & berita (tanpa halaman "show")
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('posts', AdminPostController::class)->except('show');
    });
