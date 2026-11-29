<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\RegistroUsuariosController;
use App\Http\Controllers\ImportarExcelController;
use App\Http\Controllers\EnviarMensajeController;

// PÁGINA PRINCIPAL: LOGIN
Route::get('/', function () {
    return view('login');
});

// REGISTRO DE USUARIOS
Route::post('/registro', [RegistroUsuariosController::class, 'registro'])
    ->name('registro.guardar');

// INICIO DE SESIÓN
Route::post('/entrar', [RegistroUsuariosController::class, 'autenticar'])
    ->name('login.procesar');

// PANEL ADMINISTRATIVO
Route::get('/administracion', function () {

    if (!session()->has('usuario_id')) {
        return redirect('/');
    }

    if (session('usuario_rol') !== 'administrador') {
        return redirect('/')->with('login_error', true);
    }

    return view('administracion');
})->name('administracion');

// IMPORTAR ARCHIVO EXCEL

Route::get('/admin/importar', function () {

    if (!session()->has('usuario_id')) {
        return redirect('/');
    }

    if (session('usuario_rol') !== 'administrador') {
        return redirect('/');
    }

    return app(ImportarExcelController::class)->formulario();
})->name('admin.importar');


Route::post('/admin/importar', function (Request $request) {

    if (!session()->has('usuario_id')) {
        return redirect('/');
    }

    if (session('usuario_rol') !== 'administrador') {
        return redirect('/');
    }

    return app(ImportarExcelController::class)->importar($request);
})->name('admin.importar.procesar');

// PANTALLA PARA INTRODUCIR LA CLAVE DE SEGURIDAD
Route::get('/calificaciones', function () {

    if (!session()->has('usuario_id')) {
        return redirect('/');
    }

    if (session('usuario_rol') !== 'tutor') {
        return redirect('/');
    }

    return view('clave_seguridad');
})->name('calificaciones');

// BUSCAR ALUMNO POR CLAVE DE SEGURIDAD
Route::post('/calificaciones/buscar', function (Request $request) {

    if (!session()->has('usuario_id')) {
        return redirect('/');
    }

    if (session('usuario_rol') !== 'tutor') {
        return redirect('/');
    }

    $request->validate([
        'clave_seguridad' => 'required|string|max:50'
    ]);

    $alumno = DB::table('registro_calificaciones')
        ->where('clave_seguridad', $request->clave_seguridad)
        ->first();

    if (!$alumno) {
        return back()
            ->withInput()
            ->with('error_alumno', 'Clave de seguridad incorrecta.');
    }

    return view('reporte_calificaciones', compact('alumno'));
})->name('alumno.buscar');

// CERRAR SESIÓN
Route::post('/cerrar-sesion', function (Request $request) {

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->name('logout');



// PANTALLA PARA ENVIAR MENSAJES
Route::get('/enviar-mensaje', function () {

    if (!session()->has('usuario_id')) {
        return redirect('/');
    }

    if (session('usuario_rol') !== 'administrador') {
        return redirect('/');
    }

    return view('enviar_mensaje');

})->name('enviar.mensaje');

Route::post('/enviar-mensaje', function (Request $request) {
    if (!session()->has('usuario_id')) {
        return redirect('/');
    }

    if (session('usuario_rol') !== 'administrador') {
        return redirect('/');
    }

    return app(EnviarMensajeController::class)->enviar($request);

})->name('enviar.mensaje.procesar');
