<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ImportarCalificacionesController;
use App\Http\Controllers\EnviarMensajeController;
use App\Http\Controllers\CalificacionesController;
use App\Http\Controllers\RegistroProfesorController;
use App\Http\Controllers\ListaAlumnosController;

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

// Importación de calificaciones (solo administradores)
Route::middleware('administrador')->group(function () {

    Route::post('/admin/calificaciones/importar', [
        ImportarCalificacionesController::class,
        'importar'
    ])->name('admin.calificaciones.importar');

    // Mostrar formulario de importación dentro del panel
    Route::get('/admin/calificaciones/importar/contenido', function () {
        return view('importar_calificaciones');
    });

    // Mostrar formulario de envío de mensajes
    Route::get('/admin/mensajes/contenido', function () {
    return view('enviar_mensaje');
});

// Procesar el envío de correos institucionales
Route::post('/admin/mensajes/enviar', [
    EnviarMensajeController::class,
    'enviar'
])->name('admin.mensajes.enviar');

// Módulo de consulta de calificaciones
Route::get('/admin/calificaciones/contenido', function () {
    return view('calificaciones');
});

Route::get('/admin/calificaciones/buscar', [
    CalificacionesController::class,
    'buscar'
])->name('admin.calificaciones.buscar');

Route::get('/admin/calificaciones/alumno/{id}', [
    CalificacionesController::class,
    'mostrar'
])->name('admin.calificaciones.alumno');

// Descargar PDF de calificaciones de un alumno
Route::get('/admin/calificaciones/alumno/{id}/pdf', [
    CalificacionesController::class,
    'descargarPdf'
])->name('admin.calificaciones.pdf');

// Módulo de Lista de alumnos
Route::get('/admin/alumnos/lista/contenido', [
    ListaAlumnosController::class,
    'index'
])->name('admin.alumnos.lista');

Route::get('/admin/alumnos/lista/buscar', [
    ListaAlumnosController::class,
    'buscar'
])->name('admin.alumnos.lista.buscar');

Route::get('/admin/alumnos/lista/pdf', [
    ListaAlumnosController::class,
    'descargarPdf'
])->name('admin.alumnos.lista.pdf');

// Módulo de registro de profesores
Route::get('/admin/profesores/contenido', [
    RegistroProfesorController::class,
    'index'
])->name('admin.profesores.contenido');

// Registrar profesores
Route::post('/admin/profesores/registrar', [
    RegistroProfesorController::class,
    'store'
])->name('admin.profesores.store');

// Eliminar profesor
Route::delete('/admin/profesores/{id}', [
    RegistroProfesorController::class,
    'destroy'
])->name('admin.profesores.destroy');

// Actualizar información del profesor
Route::put('/admin/profesores/{id}', [
    RegistroProfesorController::class,
    'update'
])->name('admin.profesores.update');

});
