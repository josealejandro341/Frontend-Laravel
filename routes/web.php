<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\AutorizacionController;

Route::get('/', function () {
    return redirect()->route('servicios.index');
});

Route::resource('servicios', ServicioController::class);
Route::resource('autorizaciones', AutorizacionController::class);