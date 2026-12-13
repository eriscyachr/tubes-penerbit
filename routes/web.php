<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenerbitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('penerbit.index');
});

// Hanya untuk guest (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Harus sudah login; guest otomatis diarahkan ke halaman login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin + Petugas: lihat, tambah, ubah
    Route::middleware('role:admin,petugas')->group(function () {
        Route::resource('penerbit', PenerbitController::class)->except('destroy');
    });

    // Hapus: HANYA admin
    Route::delete('penerbit/{penerbit}', [PenerbitController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('penerbit.destroy');
});

// Endpoint API untuk praktikum deployment (tanpa login)
Route::get('/api/penerbit', function () {
    return \App\Models\Penerbit::all();
});