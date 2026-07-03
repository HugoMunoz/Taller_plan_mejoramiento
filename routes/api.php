<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ConsultasController;

Route::get('/prueba', [ConsultasController::class, 'index']);
Route::get('/prueba/{habitacion}', [ConsultasController::class, 'show']);
Route::get('/agencias/{agencia}/reservas', [ConsultasController::class, 'reservasPorAgencia']);
