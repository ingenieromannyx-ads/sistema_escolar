<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EnviarMensajeController extends Controller
{
    public function enviar(Request $request)
    {
        $datos = $request->validate([
            'destinatario' => 'required|email|max:255',
            'mensaje' => 'required|string|max:10000',
        ], [
            'destinatario.required' => 'Debes escribir el correo del destinatario.',
            'destinatario.email' => 'El correo del destinatario no es válido.',
            'mensaje.required' => 'Debes escribir un mensaje.',
        ]);

        try {
            Mail::raw($datos['mensaje'], function ($correo) use ($datos) {
                $correo->to($datos['destinatario'])
                    ->subject('Mensaje de SisteMÁS inteligentes MX');
            });

            return response()->json([
                'estado' => 'correcto',
                'mensaje' => 'El correo se envió correctamente.',
            ]);

        } catch (\Throwable $e) {

            Log::error('Error al enviar correo institucional: ' . $e->getMessage());

            return response()->json([
                'estado' => 'error',
                'mensaje' => 'No fue posible enviar el correo. Verifica la configuración SMTP.',
            ], 500);
        }
    }
}
