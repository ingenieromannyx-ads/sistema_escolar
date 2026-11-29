<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Throwable;

class EnviarMensajeController extends Controller
{
    public function enviar(Request $request)
    {
        $request->validate([
            'correoPara' => 'required|email|max:255',
            'mensaje' => 'required|string|max:10000',
        ]);

        try {
            Mail::raw($request->mensaje, function ($correo) use ($request) {
                $correo->to($request->correoPara)
                    ->subject('Mensaje de SisteMÁS inteligentes');
            });

            return redirect()
                ->route('enviar.mensaje')
                ->with('correo_enviado', true);
        } catch (Throwable $e) {
            Log::error('Error al enviar correo: ' . $e->getMessage());

            return redirect()
                ->route('enviar.mensaje')
                ->withInput()
                ->with('correo_error', 'No fue posible enviar el correo. Verifica la configuración de Gmail e inténtalo nuevamente.');
        }
    }
}
