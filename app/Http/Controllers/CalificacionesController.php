<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class CalificacionesController extends Controller
{
    // Buscar alumno por nombre completo
    public function buscar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $nombre = trim($request->nombre);

        $alumnos = DB::table('importar_calificaciones')
            ->select(
                'id',
                'nombre',
                'apellido_paterno',
                'apellido_materno',
                'grado',
                'grupo'
            )
            ->whereRaw(
                "CONCAT_WS(' ', nombre, apellido_paterno, apellido_materno) LIKE ?",
                ['%' . $nombre . '%']
            )
            ->orderBy('apellido_paterno')
            ->orderBy('nombre')
            ->limit(20)
            ->get();

        return response()->json([
            'estado' => 'correcto',
            'alumnos' => $alumnos,
        ]);
    }

    // Consultar calificaciones de un alumno
    public function mostrar($id)
    {
        $alumno = DB::table('importar_calificaciones')
            ->where('id', $id)
            ->first();

        if (!$alumno) {
            return response()->json([
                'estado' => 'error',
                'mensaje' => 'No se encontró al alumno.',
            ], 404);
        }

        return response()->json([
            'estado' => 'correcto',
            'alumno' => $alumno,
        ]);
    }

        // Generar PDF de calificaciones de un alumno
    public function descargarPdf($id)
    {
        $alumno = DB::table('importar_calificaciones')
            ->where('id', $id)
            ->first();

        if (!$alumno) {
            abort(404, 'No se encontró al alumno.');
        }

        $pdf = Pdf::loadView('pdf_calificaciones_alumno', compact('alumno'))
            ->setPaper('letter', 'landscape');

        return $pdf->download(
            'calificaciones_' . $alumno->nombre . '_' . $alumno->apellido_paterno . '.pdf'
        );
    }

}
