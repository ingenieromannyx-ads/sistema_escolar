<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RegistroUsuariosController extends Controller
{

    // REGISTRO DE USUARIOS
    public function registro(Request $request)
    {
        try {

            $request->validate([
                'registro_usuario' => 'required|string|max:50|unique:registro_usuarios,usuario',
                'registro_password' => 'required|string|min:8',
                'rol' => 'required|in:administrador,tutor',
            ]);

            DB::table('registro_usuarios')->insert([
                'usuario' => $request->registro_usuario,
                'password' => Hash::make($request->registro_password),
                'rol' => $request->rol,
            ]);

            return back()->with('registro_exitoso', true);
        } catch (\Illuminate\Validation\ValidationException $e) {

            if (isset($e->errors()['registro_usuario'])) {
                return back()
                    ->withInput($request->except('registro_password'))
                    ->with('usuario_duplicado', true);
            }

            return back()
                ->withInput($request->except('registro_password'))
                ->with('registro_no_exitoso', true)
                ->withErrors($e->errors());
        } catch (\Exception $e) {

            Log::error('ERROR AL REGISTRAR USUARIO: ' . $e->getMessage());

            return back()->with('registro_no_exitoso', true);
        }
    }


    // INICIO DE SESIÓN
    public function autenticar(Request $request)
    {
        $request->validate([
            'login_usuario' => 'required|string',
            'login_password' => 'required|string',
        ]);

        $usuario = DB::table('registro_usuarios')
            ->where('usuario', $request->login_usuario)
            ->first();

        if (
            !$usuario ||
            !Hash::check($request->login_password, $usuario->password)
        ) {
            return back()
                ->with('login_error', true)
                ->withInput($request->only('login_usuario'));
        }

        $request->session()->regenerate();

        session([
            'usuario_id' => $usuario->id,
            'usuario_nombre' => $usuario->usuario,
            'usuario_rol' => $usuario->rol,
        ]);

        // REDIRECCIÓN SEGÚN EL ROL
        if ($usuario->rol === 'administrador') {
            return redirect()->route('administracion');
        }

        if ($usuario->rol === 'tutor') {
            return redirect()->route('calificaciones');
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('login_error', true);
    }
}
