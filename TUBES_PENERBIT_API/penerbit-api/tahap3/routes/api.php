<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PenerbitController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    // Tanpa token
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')->name('login');

    Route::apiResource('penerbit', PenerbitController::class)
        ->only(['index', 'store', 'show']);

    // Wajib token
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Ubah: admin dan petugas
        Route::put('/penerbit/{penerbit}', [PenerbitController::class, 'update'])
            ->middleware('role:admin,petugas')
            ->can('update', 'penerbit')->name('penerbit.update');

        // Hapus: hanya admin
        Route::delete('/penerbit/{penerbit}', [PenerbitController::class, 'destroy'])
            ->middleware('role:admin')
            ->can('delete', 'penerbit')->name('penerbit.destroy');
    });
});
