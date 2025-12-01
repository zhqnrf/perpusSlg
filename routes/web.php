<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DokumenController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\JenisController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'landing'])->name('landing');
Route::get('/dokumen/{dokuman}', [PublicController::class, 'showDokumen'])->name('public.dokumen.show');
Route::get('/koleksi/semua', [PublicController::class, 'allBooks'])->name('public.books.all');
Route::post('/chatbot', [PublicController::class, 'chatBot'])->name('public.chatbot');
/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::get('/admin', [DokumenController::class, 'index'])->name('admin.landing');

Route::prefix('admin')->name('admin.')->group(function () {
        // CRUD Jenis Dokumen
    Route::get('/jenis',              [JenisController::class, 'index'])->name('jenis.index');
    Route::post('/jenis',             [JenisController::class, 'store'])->name('jenis.store');
    Route::put('/jenis/{jenis}',      [JenisController::class, 'update'])->name('jenis.update');
    Route::delete('/jenis/{jenis}',   [JenisController::class, 'destroy'])->name('jenis.destroy');

    Route::get('/dokumen',           [DokumenController::class, 'index'])->name('dokumen.index');
    Route::get('/dokumen/create',    [DokumenController::class, 'create'])->name('dokumen.create');
    Route::post('/dokumen',          [DokumenController::class, 'store'])->name('dokumen.store');
 Route::get('/users',              [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create',       [UserController::class, 'create'])->name('users.create');
    Route::post('/users',             [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit',  [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}',       [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',    [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/dokumen/{dokuman}',          [DokumenController::class, 'show'])->name('dokumen.show');
    Route::get('/dokumen/{dokuman}/edit',     [DokumenController::class, 'edit'])->name('dokumen.edit');
    Route::put('/dokumen/{dokuman}',          [DokumenController::class, 'update'])->name('dokumen.update');
    Route::delete('/dokumen/{dokuman}',       [DokumenController::class, 'destroy'])->name('dokumen.destroy');
});

