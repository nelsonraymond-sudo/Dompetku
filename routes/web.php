<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CekLogin;
use App\Http\Middleware\CekTipeUser;

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');


Route::middleware([CekLogin::class])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // 1. Read (TAMPIL HALAMAN UTAMA)
    Route::get('/', [TransaksiController::class, 'index']);
    
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');

    // 2. Create (View)
    Route::get('/transaksi/create', [TransaksiController::class, 'create'])
        ->name('transaksi.create');

    // 3. Create (Logic)
    Route::post('/transaksi', [TransaksiController::class, 'store'])
        ->name('transaksi.store');

    // Laporan
    Route::get('/laporan', function () {
        return view('laporan');
    })->middleware(CekTipeUser::class);

});
