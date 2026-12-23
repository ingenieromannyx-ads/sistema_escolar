<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CalificacionesImport;
use Illuminate\Validation\ValidationException;

class ImportarCalificacionesController extends Controller
{
    /**
     * Mostrar la sección de importación.
     */
    public function index()
    {
        return view('importar_calificaciones');
    }

   /**
 * Recibir y validar el archivo Excel.
 */
public function importar(Request $request)
{
    $validator = Validator::make($request->all(), [
        'archivo' => 'required|file|mimes:xlsx,xls,csv|max:10240',
    ], [
        'archivo.required' => 'Debes seleccionar un archivo Excel.',
        'archivo.mimes' => 'El archivo debe ser Excel (.xlsx, .xls) o CSV.',
        'archivo.max' => 'El archivo no puede superar los 10 MB.',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'estado' => 'error',
            'mensaje' => $validator->errors()->first(),
        ], 422);
    }

    try {
        DB::transaction(function () use ($request) {
            Excel::import(
                new CalificacionesImport(),
                $request->file('archivo')
            );
        });

        return response()->json([
            'estado' => 'correcto',
            'mensaje' => 'El archivo se importó correctamente.',
        ]);

    } catch (ValidationException $e) {

    return response()->json([
        'estado' => 'error',
        'mensaje' => collect($e->errors())->flatten()->first(),
    ], 422);

} catch (\Throwable $e) {

    \Illuminate\Support\Facades\Log::error(
    'Error al importar calificaciones: ' . $e->getMessage()
);

    return response()->json([
        'estado' => 'error',
        'mensaje' => 'Ocurrió un error al procesar el archivo. Revisa el registro del sistema.',
    ], 500);
}
}
}
