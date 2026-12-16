<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\PdfController;

Route::get('/', [PublicController::class, 'index'])->name('home');

Route::get('/wisata/{wisata}', [PublicController::class, 'show'])
    ->name('public.wisata.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [WisataController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/wisata/export-pdf', [PdfController::class, 'wisata'])
        ->name('wisata.pdf');

    Route::resource('wisata', WisataController::class)
        ->except(['show'])
        ->parameters(['wisata' => 'wisata']);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
