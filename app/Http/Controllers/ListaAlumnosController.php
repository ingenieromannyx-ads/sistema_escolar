<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ListaAlumnosController extends Controller
{
    // Mostrar los filtros de la lista de alumnos
    public function index()
    {
        $grados = DB::table('importar_calificaciones')
            ->select('grado')
            ->distinct()
            ->orderBy('grado')
            ->pluck('grado');

        $grupos = DB::table('importar_calificaciones')
            ->select('grupo')
            ->distinct()
            ->orderBy('grupo')
            ->pluck('grupo');

        return view('lista_alumnos', compact('grados', 'grupos'));
    }

    // Buscar alumnos por grado y grupo
    public function buscar(Request $request)
    {
        $request->validate([
            'grado' => 'nullable|integer|min:1',
            'grupo' => 'nullable|string|max:10',
        ]);

        $consulta = DB::table('importar_calificaciones');

        if ($request->filled('grado')) {
            $consulta->where('grado', $request->grado);
        }

        if ($request->filled('grupo')) {
            $consulta->where('grupo', $request->grupo);
        }

        $alumnos = $consulta
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->orderBy('nombre')
            ->get();

        return view('lista_alumnos_resultados', [
    'alumnos' => $alumnos,
    'gradoSeleccionado' => $request->grado ?: 'Todos',
    'grupoSeleccionado' => $request->grupo ?: 'Todos',
]);
    }

    // Descargar lista de alumnos en PDF
public function descargarPdf(Request $request)
{
    $request->validate([
        'grado' => 'nullable|integer|min:1',
        'grupo' => 'nullable|string|max:10',
    ]);

    $consulta = DB::table('importar_calificaciones');

    if ($request->filled('grado')) {
        $consulta->where('grado', $request->grado);
    }

    if ($request->filled('grupo')) {
        $consulta->where('grupo', $request->grupo);
    }

    $alumnos = $consulta
        ->orderBy('apellido_paterno')
        ->orderBy('apellido_materno')
        ->orderBy('nombre')
        ->get();

    $gradoSeleccionado = $request->grado ?: 'Todos';
    $grupoSeleccionado = $request->grupo ?: 'Todos';

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'pdf_lista_alumnos',
        compact('alumnos', 'gradoSeleccionado', 'grupoSeleccionado')
    )->setPaper('letter', 'landscape');

    return $pdf->download('lista_de_alumnos.pdf');
}

}