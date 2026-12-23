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
}