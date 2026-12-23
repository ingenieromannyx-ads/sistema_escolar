<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function entrar(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string|max:50',
            'contrasena' => 'required|string',
        ]);

        // Buscar al administrador
        $administrador = DB::table('administradores')
            ->where('usuario', $request->usuario)
            ->first();

        // Verificar usuario y contraseña
        if (!$administrador || !Hash::check($request->contrasena, $administrador->contrasena)) {
            return back()->withErrors([
                'login' => 'Usuario o contraseña incorrectos.'
            ])->withInput();
        }

        // Iniciar sesión del administrador
        $request->session()->regenerate();

        $request->session()->put([
            'administrador_id' => $administrador->id,
            'administrador_usuario' => $administrador->usuario,
            'rol' => 'administrador',
        ]);

        return redirect('/panel-admin');
    }

    public function salir(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

