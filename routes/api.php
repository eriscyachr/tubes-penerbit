<?php

use App\Http\Controllers\Api\PenerbitController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('penerbit', PenerbitController::class);
});
// Endpoint API penerbit