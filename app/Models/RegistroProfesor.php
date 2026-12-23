<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroProfesor extends Model
{
    protected $table = 'registro_profesores';

    protected $fillable = [
        'nombre_completo',
        'correo_electronico',
        'telefono',
        'materias',
        'asignaciones',
    ];

    protected $casts = [
        'asignaciones' => 'array',
    ];
}