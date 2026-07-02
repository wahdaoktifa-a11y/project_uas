<?php

use App\Http\Controllers\PageController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(['web'])->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/tentang', [PageController::class, 'about'])->name('about');
    Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');
    Route::get('/daftar', [PageController::class, 'registerForm'])->name('register.form');
    Route::post('/daftar', [PageController::class, 'registerSubmit'])->name('register.submit');
    Route::get('/admin/login', [PageController::class, 'adminLogin'])->name('admin.login');
    Route::post('/admin/login', [PageController::class, 'adminAuthenticate'])->name('admin.authenticate');
    Route::post('/admin/logout', [PageController::class, 'adminLogout'])->name('admin.logout');

    Route::prefix('admin')->middleware([AdminMiddleware::class])->group(function () {
        Route::get('/', [PageController::class, 'admin'])->name('admin.dashboard');
        Route::get('/pendaftar/{pendaftar}/edit', [PageController::class, 'editRegistrant'])->name('admin.pendaftar.edit');
        Route::put('/pendaftar/{pendaftar}', [PageController::class, 'updateRegistrant'])->name('admin.pendaftar.update');
        Route::delete('/pendaftar/{pendaftar}', [PageController::class, 'destroyRegistrant'])->name('admin.pendaftar.destroy');
    });
});
