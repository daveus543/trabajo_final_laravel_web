<?php

use App\Http\Controllers\PerfumeController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Catálogo público
Route::get('/', [PerfumeController::class, 'index'])->name('catalog.index');
Route::get('/perfume/{perfume}', [PerfumeController::class, 'show'])->name('catalog.show');

// Páginas para usuarios no logueados (Login y Registro)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [PerfumeController::class, 'showLogin'])->name('login');
    Route::post('/login', [PerfumeController::class, 'login'])->name('login.post');
    Route::get('/register', [PerfumeController::class, 'showRegister'])->name('register');
    Route::post('/register', [PerfumeController::class, 'register'])->name('register.post');
});

// Acciones protegidas (Cerrar sesión y Reseñas)
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [PerfumeController::class, 'logout'])->name('logout');
    Route::post('/perfume/{perfume}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
});