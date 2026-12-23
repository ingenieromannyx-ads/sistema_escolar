<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CalificacionesImport implements ToCollection, WithHeadingRow
{
    private array $materias = [
        'espanol',
        'matematicas',
        'ciencias',
        'formacion_civica',
        'historia',
        'geografia',
        'ingles',
        'educacion_fisica',
    ];

    /**
     * Los encabezados están en la segunda fila del Excel.
     */
    public function headingRow(): int
    {
        return 2;
    }

    /**
     * Procesar las filas del archivo.
     */
    public function collection(Collection $rows): void
    {
        if ($rows->isEmpty()) {
            throw ValidationException::withMessages([
                'archivo' => 'El archivo no contiene alumnos para importar.',
            ]);
        }

        // Obtener los encabezados del Excel.
        $encabezados = array_keys($rows->first()->toArray());

        // Detectar automáticamente el semestre.
        $semestresDetectados = [];

        for ($semestre = 1; $semestre <= 6; $semestre++) {
            $columnas = [];

            foreach ($this->materias as $materia) {
                $columnas[] = $materia . '_sem' . $semestre;
            }

            if (count(array_intersect($columnas, $encabezados)) === 8) {
                $semestresDetectados[] = $semestre;
            }
        }

        if (count($semestresDetectados) !== 1) {
            throw ValidationException::withMessages([
                'archivo' => 'No se pudo identificar un único semestre. Revisa los encabezados del Excel.',
            ]);
        }

        $semestre = $semestresDetectados[0];

        // Verificar los encabezados obligatorios.
        $columnasObligatorias = [
            'clave_seguridad',
            'nombre',
            'apellido_paterno',
            'apellido_materno',
            'grado',
            'grupo',
        ];

        foreach ($this->materias as $materia) {
            $columnasObligatorias[] = $materia . '_sem' . $semestre;
        }

        $faltantes = array_diff($columnasObligatorias, $encabezados);

        if (!empty($faltantes)) {
            throw ValidationException::withMessages([
                'archivo' => 'Faltan columnas obligatorias: ' . implode(', ', $faltantes),
            ]);
        }

        $registros = [];
        $claves = [];

        // Validar todos los alumnos antes de guardar.
        foreach ($rows as $indice => $fila) {

            $datos = $fila->toArray();

            // Ignorar filas completamente vacías.
            if (empty(array_filter($datos, fn ($valor) => $valor !== null && $valor !== ''))) {
                continue;
            }

            $reglas = [
                'clave_seguridad' => 'required|string|max:50',
                'nombre' => 'required|string|max:100',
                'apellido_paterno' => 'required|string|max:100',
                'apellido_materno' => 'nullable|string|max:100',
                'grado' => 'required|integer|min:1|max:6',
                'grupo' => 'required|string|max:10',
            ];

            foreach ($this->materias as $materia) {
                $campo = $materia . '_sem' . $semestre;

                $reglas[$campo] = 'nullable|numeric|between:0,10';
            }

            $validator = Validator::make($datos, $reglas);

            if ($validator->fails()) {
                throw ValidationException::withMessages([
                    'archivo' => 'Error en la fila ' . ($indice + 3) . ': ' .
                        implode(' ', $validator->errors()->all()),
                ]);
            }

            $clave = trim($datos['clave_seguridad']);

            // Evitar claves repetidas dentro del mismo Excel.
            if (in_array($clave, $claves, true)) {
                throw ValidationException::withMessages([
                    'archivo' => 'La clave de seguridad ' . $clave . ' está repetida en el Excel.',
                ]);
            }

            $claves[] = $clave;

            $registro = [
                'clave_seguridad' => $clave,
                'nombre' => trim($datos['nombre']),
                'apellido_paterno' => trim($datos['apellido_paterno']),
                'apellido_materno' => $datos['apellido_materno'] ?? null,
                'grado' => $datos['grado'],
                'grupo' => trim($datos['grupo']),
                'updated_at' => now(),
            ];

            // Guardar únicamente las materias del semestre detectado.
            foreach ($this->materias as $materia) {
                $campo = $materia . '_sem' . $semestre;

                $registro[$campo] = $datos[$campo] ?? null;
            }

            $registros[] = $registro;
        }

        if (empty($registros)) {
            throw ValidationException::withMessages([
                'archivo' => 'No se encontraron registros válidos para importar.',
            ]);
        }

        // Insertar alumnos nuevos o actualizar los existentes.
        foreach ($registros as $registro) {

            $clave = $registro['clave_seguridad'];

            DB::table('importar_calificaciones')->updateOrInsert(
                ['clave_seguridad' => $clave],
                $registro
            );
        }
    }
}

