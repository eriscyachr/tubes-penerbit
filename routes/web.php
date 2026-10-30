<?php

use App\Http\Controllers\PenerbitController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('penerbit.index');
});

// Satu baris ini membuat 7 route: index, create, store, show, edit, update, destroy
Route::resource('penerbit', PenerbitController::class);
