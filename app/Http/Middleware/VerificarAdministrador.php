<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarAdministrador
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            session('rol') !== 'administrador' ||
            !session()->has('administrador_id')
        ) {
            if ($request->expectsJson()) {
                return response()->json([
                    'estado' => 'error',
                    'mensaje' => 'Tu sesión ha expirado. Inicia sesión nuevamente.',
                ], 401);
            }

            return redirect('/');
        }

        return $next($request);
    }
}