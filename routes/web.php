<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CekLogin;
use App\Http\Middleware\CekTipeUser;
use App\Http\Controllers\LaporanController;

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

    // 4. Edit 
    Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');

    // Update 
    Route::put('/transaksi/{id}', [TransaksiController::class, 'update'])->name('transaksi.update');

    // Delete 
    Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

});
