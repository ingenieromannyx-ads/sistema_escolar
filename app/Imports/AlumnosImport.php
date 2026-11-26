<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AlumnosImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows): void
    {
        $materias = [
            'espanol',
            'matematicas',
            'ciencias',
            'formacion_civica',
            'historia',
            'geografia',
            'ingles',
            'educacion_fisica',
        ];

        foreach ($rows as $fila) {

            // Obtener clave de seguridad
            $clave = trim((string) ($fila['clave_seguridad'] ?? ''));

            // Ignorar filas sin clave
            if ($clave === '') {
                continue;
            }

            // Evitar alumnos duplicados
            $existe = DB::table('registro_calificaciones')
                ->where('clave_seguridad', $clave)
                ->exists();

            if ($existe) {
                continue;
            }

            // Datos personales
            $datos = [
                'clave_seguridad' => $clave,
                'nombre' => $fila['nombre'] ?? null,
                'apellido_paterno' => $fila['apellido_paterno'] ?? null,
                'apellido_materno' => $fila['apellido_materno'] ?? null,
                'grado' => $fila['grado'] ?? null,
                'grupo' => $fila['grupo'] ?? null,
            ];

            // Calificaciones semestrales
            $promedios = [];

            foreach ($materias as $materia) {

                $calificaciones = [];

                for ($semestre = 1; $semestre <= 6; $semestre++) {

                    $campo = $materia . '_sem' . $semestre;

                    $calificacion = $fila[$campo] ?? null;

                    $datos[$campo] = $calificacion;

                    if ($calificacion !== null && $calificacion !== '' && is_numeric($calificacion)) {
                        $calificaciones[] = (float) $calificacion;
                    }
                }

                // Calcular promedio de la materia
                if (count($calificaciones) > 0) {

                    $promedioMateria = round(
                        array_sum($calificaciones) / count($calificaciones),
                        2
                    );

                    $datos[$materia] = $promedioMateria;

                    $promedios[] = $promedioMateria;

                } else {

                    $datos[$materia] = null;
                }
            }

            // Calcular promedio general
            $datos['promedio'] = count($promedios) > 0
                ? round(array_sum($promedios) / count($promedios), 2)
                : null;

            // Guardar alumno en MySQL
            DB::table('registro_calificaciones')->insert($datos);
        }
    }
}
