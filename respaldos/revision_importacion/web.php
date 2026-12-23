
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ImportarCalificacionesController;

Route::get('/', function () {
    return view('index');
});

// Registro de administradores y tutores
Route::post('/registro', [RegistroController::class, 'registrar'])
    ->name('registro');

// Inicio de sesión
Route::post('/entrar', [LoginController::class, 'entrar'])
    ->name('entrar');

// Cerrar sesión
Route::post('/salir', [LoginController::class, 'salir'])
    ->name('salir');

// Panel administrativo protegido
Route::get('/panel-admin', function () {

    if (
        session('rol') !== 'administrador' ||
        !session()->has('administrador_id')
    ) {
        return redirect('/');
    }

    return view('panel_admin');

});

// Importación de calificaciones
Route::get('/admin/calificaciones/importar', [
    ImportarCalificacionesController::class,
    'index'
])->name('admin.calificaciones.index');

Route::post('/admin/calificaciones/importar', [
    ImportarCalificacionesController::class,
    'importar'
])->name('admin.calificaciones.importar');

// Mostrar formulario de importación dentro del panel
Route::get('/admin/calificaciones/importar/contenido', function () {
    return view('importar_calificaciones');
});
