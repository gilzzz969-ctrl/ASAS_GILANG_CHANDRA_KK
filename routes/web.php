<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// === HALAMAN PUBLIK (BISA DIAKSES TANPA LOGIN) ===
Route::view('/', 'dashboard')->name('dashboard');
Route::get('/data-guru', [PublicController::class, 'guru'])->name('public.guru');
Route::get('/profil', [PublicController::class, 'about'])->name('public.about');

// === AUTENTIKASI ADMIN ===
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// === HALAMAN ADMIN (WAJIB LOGIN) ===
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin -> menampilkan dashboard
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // Kelola Guru (CRUD) -> masuk ke JurusanController (admin.guru.index, admin.guru.store, dll.)
    Route::resource('guru', JurusanController::class);
});