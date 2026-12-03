<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;

Route::get('/', [JurusanController::class, 'index'])->name('dashboard');
Route::get('/guru', [JurusanController::class, 'guru'])->name('guru.index');
Route::post('/guru', [JurusanController::class, 'storeGuru'])->name('guru.store');
Route::get('/about', [JurusanController::class, 'about'])->name('about');