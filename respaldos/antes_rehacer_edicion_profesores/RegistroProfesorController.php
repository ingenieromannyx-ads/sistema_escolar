<?php

namespace App\Http\Controllers;

use App\Models\RegistroProfesor;
use Illuminate\Http\Request;

class RegistroProfesorController extends Controller
{
    // Mostrar profesores registrados
    public function index()
    {
        $profesores = RegistroProfesor::orderBy('nombre_completo')->get();

        return view('registro_profesores', compact('profesores'));
    }

    // Registrar un nuevo profesor
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'correo_electronico' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:30',
            'materias' => 'nullable|string',
        ]);

        RegistroProfesor::create($datos);

        return response()->json([
            'success' => true,
            'message' => 'Profesor registrado correctamente.'
        ]);
    }

    // Eliminar profesor
public function destroy($id)
{
    $profesor = RegistroProfesor::findOrFail($id);

    $profesor->delete();

    return response()->json([
        'success' => true,
        'message' => 'Profesor eliminado correctamente.'
    ]);
}

    // Actualizar información del profesor
    public function update(Request $request, $id)
    {
        $profesor = RegistroProfesor::findOrFail($id);

        $datos = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'correo_electronico' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:30',
            'materias' => 'nullable|string',
        ]);

        $profesor->update($datos);

        return response()->json([
            'success' => true,
            'message' => 'Profesor actualizado correctamente.'
        ]);
    }

}
