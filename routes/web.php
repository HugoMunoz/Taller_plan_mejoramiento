<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('consultas')->controller(ConsultasController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('hoteles', 'hoteles');
    Route::get('habitaciones', 'habitaciones');
    Route::get('agencias', 'agencias');
    Route::get('particulares', 'particulares');
    Route::get('categorias', 'categorias');
    Route::get('reservas-agencia', 'reservasAgencia');
    Route::get('reservas-particulares', 'reservasParticulares');
});
