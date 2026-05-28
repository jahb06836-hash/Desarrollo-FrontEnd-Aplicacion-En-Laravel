<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\MantenimientoController;

Route::get('/', function () {
    return redirect()->route('equipos.index');
});

Route::resource('equipos', EquipoController::class);
Route::resource('ubicaciones', UbicacionController::class);
Route::resource('mantenimientos', MantenimientoController::class);