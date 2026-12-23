<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CalificacionesImport;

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
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::transaction(function () use ($request) {
                Excel::import(
                    new CalificacionesImport(),
                    $request->file('archivo')
                );
            });

            return back()->with(
                'importacion_exitosa',
                'El archivo se importó correctamente.'
            );

        } catch (\Throwable $e) {

            return back()->with(
                'error_importacion',
                'No fue posible importar el archivo. Verifica sus columnas y datos.'
            );
        }
    }
}
