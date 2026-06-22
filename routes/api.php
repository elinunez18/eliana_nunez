<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocalidadController;
use App\Http\Controllers\EventoController;

Route::get('/localidades', [LocalidadController::class, 'index']);
Route::post('/localidades', [LocalidadController::class, 'store']);

Route::get('/eventos', [EventoController::class, 'index']);
Route::post('/eventos', [EventoController::class, 'store']);
Route::get('/eventos/{evento}', [EventoController::class, 'show']);
Route::put('/eventos/{evento}', [EventoController::class, 'update']);
Route::delete('/eventos/{evento}', [EventoController::class, 'destroy']);
