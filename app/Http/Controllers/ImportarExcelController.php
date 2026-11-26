<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AlumnosImport;
use Throwable;

class ImportarExcelController extends Controller
{
    public function formulario()
    {
        return view('admin_importar');
    }

    public function importar(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(
                new AlumnosImport,
                $request->file('archivo')
            );

            return back()->with(
                'importacion_exitosa',
                'La importación del archivo Excel terminó correctamente.'
            );

        } catch (Throwable $e) {

            Log::error('Error al importar Excel: ' . $e->getMessage());

            return back()->with(
                'importacion_error',
                'No fue posible importar el archivo. Revisa su estructura y contenido.'
            );
        }
    }
}

