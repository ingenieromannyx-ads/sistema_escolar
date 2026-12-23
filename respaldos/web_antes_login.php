<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistroController;

Route::get('/', function () {
    return view('index');
});

// Registro de administradores y tutores
Route::post('/registro', [RegistroController::class, 'registrar'])
    ->name('registro');

// Panel administrativo
Route::get('/panel-admin', function () {
    return view('panel_admin');
});
