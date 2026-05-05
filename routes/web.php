<?php

use App\Http\Controllers\ConsultasController;
use Illuminate\Support\Facades\Route;

// Esta es la ruta que falta para la raíz '/'
Route::get('/', function () {
    return view('welcome'); 
});

// O si quieres que cargue algo de tu controlador:
Route::get('/goles', [ConsultasController::class, 'index']);