<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegistroController extends Controller
{
    public function registrar(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string|max:50',
            'contrasena' => 'required|string|min:8',
            'rol' => 'required|in:administrador,tutor',
        ]);

        // Determinar la tabla según el rol
        $tabla = $request->rol === 'administrador'
            ? 'administradores'
            : 'tutor_alumno';

        // Comprobar que el usuario no exista en ninguna tabla
        $existe = DB::table('administradores')
            ->where('usuario', $request->usuario)
            ->exists();

        $existeTutor = DB::table('tutor_alumno')
            ->where('usuario', $request->usuario)
            ->exists();

        if ($existe || $existeTutor) {
            return back()->withErrors([
                'usuario' => 'Este nombre de usuario ya está registrado.'
            ])->withInput();
        }

        // Guardar el registro
        DB::table($tabla)->insert([
            'usuario' => $request->usuario,
            'contrasena' => Hash::make($request->contrasena),
        ]);

        return back()->with('registro_exitoso', 'Registro realizado correctamente.');
    }
}

