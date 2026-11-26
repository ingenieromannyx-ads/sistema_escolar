<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Calificaciones | SisteMÁS inteligentes</title>
    <link rel="stylesheet" href="{{ asset('css/reporte_calificaciones.css') }}">
</head>
<body>

@php
    $materias = [
        'Español' => [
            'campo' => 'espanol',
            'semestres' => [
                'espanol_sem1', 'espanol_sem2', 'espanol_sem3',
                'espanol_sem4', 'espanol_sem5', 'espanol_sem6'
            ]
        ],
        'Matemáticas' => [
            'campo' => 'matematicas',
            'semestres' => [
                'matematicas_sem1', 'matematicas_sem2', 'matematicas_sem3',
                'matematicas_sem4', 'matematicas_sem5', 'matematicas_sem6'
            ]
        ],
        'Ciencias' => [
            'campo' => 'ciencias',
            'semestres' => [
                'ciencias_sem1', 'ciencias_sem2', 'ciencias_sem3',
                'ciencias_sem4', 'ciencias_sem5', 'ciencias_sem6'
            ]
        ],
        'Formación Cívica' => [
            'campo' => 'formacion_civica',
            'semestres' => [
                'formacion_civica_sem1', 'formacion_civica_sem2',
                'formacion_civica_sem3', 'formacion_civica_sem4',
                'formacion_civica_sem5', 'formacion_civica_sem6'
            ]
        ],
        'Historia' => [
            'campo' => 'historia',
            'semestres' => [
                'historia_sem1', 'historia_sem2', 'historia_sem3',
                'historia_sem4', 'historia_sem5', 'historia_sem6'
            ]
        ],
        'Geografía' => [
            'campo' => 'geografia',
            'semestres' => [
                'geografia_sem1', 'geografia_sem2', 'geografia_sem3',
                'geografia_sem4', 'geografia_sem5', 'geografia_sem6'
            ]
        ],
        'Inglés' => [
            'campo' => 'ingles',
            'semestres' => [
                'ingles_sem1', 'ingles_sem2', 'ingles_sem3',
                'ingles_sem4', 'ingles_sem5', 'ingles_sem6'
            ]
        ],
        'Educación Física' => [
            'campo' => 'educacion_fisica',
            'semestres' => [
                'educacion_fisica_sem1', 'educacion_fisica_sem2',
                'educacion_fisica_sem3', 'educacion_fisica_sem4',
                'educacion_fisica_sem5', 'educacion_fisica_sem6'
            ]
        ],
    ];

    // Calcular promedio general de cada semestre
    $promediosSemestrales = [];

    for ($semestre = 1; $semestre <= 6; $semestre++) {

        $calificacionesSemestre = [];

        foreach ($materias as $materia) {

            $campo = $materia['semestres'][$semestre - 1];
            $calificacion = $alumno->$campo;

            if ($calificacion !== null && $calificacion !== '' && is_numeric($calificacion)) {
                $calificacionesSemestre[] = (float) $calificacion;
            }
        }

        // Solo mostrar el promedio cuando existen las 8 calificaciones
        $promediosSemestrales[$semestre] =
            count($calificacionesSemestre) === count($materias)
                ? round(array_sum($calificacionesSemestre) / count($materias), 2)
                : null;
    }
@endphp

<main class="contenedor" id="reporteCalificaciones">

    <header class="encabezado">
        <div class="logo">
            <h1>SisteMÁS inteligentes</h1>
            <p>Sistema Escolar</p>
        </div>

        <div class="titulo-reporte">
            <h2>Reporte de Calificaciones</h2>
            <p>Historial académico del alumno</p>
        </div>
    </header>

    <section class="datos-alumno">
        <h3>Información del alumno</h3>

        <div class="datos-grid">
            <div>
                <strong>Nombre:</strong>
                <span>
                    {{ $alumno->nombre }}
                    {{ $alumno->apellido_paterno }}
                    {{ $alumno->apellido_materno }}
                </span>
            </div>

            <div>
                <strong>Clave de seguridad:</strong>
                <span>{{ $alumno->clave_seguridad }}</span>
            </div>

            <div>
                <strong>Grado:</strong>
                <span>{{ $alumno->grado }}°</span>
            </div>

            <div>
                <strong>Grupo:</strong>
                <span>{{ $alumno->grupo }}</span>
            </div>
        </div>
    </section>

    <section class="tabla-reporte">
        <h3>Historial de calificaciones por semestre</h3>

        <div class="tabla-responsive">
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">Materia</th>
                        <th colspan="6">Semestres</th>
                        <th rowspan="2">Promedio</th>
                    </tr>
                    <tr>
                        <th>1</th>
                        <th>2</th>
                        <th>3</th>
                        <th>4</th>
                        <th>5</th>
                        <th>6</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($materias as $nombreMateria => $materia)
                        <tr>
                            <td class="nombre-materia">
                                {{ $nombreMateria }}
                            </td>

                            @foreach ($materia['semestres'] as $campo)
                                @php
                                    $calificacion = $alumno->$campo;

                                    $clase = $calificacion !== null && $calificacion <= 5
                                        ? 'reprobatoria'
                                        : ($calificacion !== null && $calificacion >= 6
                                            ? 'aprobatoria'
                                            : '');
                                @endphp

                                <td class="calificacion {{ $clase }}">
                                    {{ $calificacion !== null
                                        ? number_format((float) $calificacion, 1)
                                        : '' }}
                                </td>
                            @endforeach

                            @php
                                $promedioMateria = $alumno->{$materia['campo']};

                                $clasePromedio = $promedioMateria !== null && $promedioMateria <= 5
                                    ? 'reprobatoria'
                                    : ($promedioMateria !== null && $promedioMateria >= 6
                                        ? 'aprobatoria'
                                        : '');
                            @endphp

                            <td class="promedio {{ $clasePromedio }}">
                                {{ $promedioMateria !== null
                                    ? number_format((float) $promedioMateria, 1)
                                    : '' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>

                    <!-- PROMEDIO GENERAL POR SEMESTRE -->
                    <tr>
                        <th class="nombre-materia">
                            PROMEDIO GENERAL POR SEMESTRE
                        </th>

                        @foreach ($promediosSemestrales as $promedioSemestre)
                            @php
                                $claseSemestre = $promedioSemestre !== null && $promedioSemestre <= 5
                                    ? 'reprobatoria'
                                    : ($promedioSemestre !== null && $promedioSemestre >= 6
                                        ? 'aprobatoria'
                                        : '');
                            @endphp

                            <th class="{{ $claseSemestre }}">
                                {{ $promedioSemestre !== null
                                    ? number_format($promedioSemestre, 2)
                                    : '' }}
                            </th>
                        @endforeach

                        <th>—</th>
                    </tr>

                    <!-- PROMEDIO GENERAL DEL ALUMNO -->
                    <tr>
                        <th colspan="7">TOTAL GENERAL DEL ALUMNO</th>
                        <th id="promedioGeneral"
                            class="{{ $alumno->promedio !== null && $alumno->promedio <= 5
                                ? 'reprobatoria'
                                : ($alumno->promedio !== null && $alumno->promedio >= 6
                                    ? 'aprobatoria'
                                    : '') }}">

                            {{ $alumno->promedio !== null
                                ? number_format((float) $alumno->promedio, 2)
                                : '' }}
                        </th>
                    </tr>

                </tfoot>
            </table>
        </div>
    </section>

    <section class="leyenda">
        <h3>Interpretación de calificaciones</h3>

        <div>
            <span class="reprobatoria">0 a 5</span>
            <span>Reprobatoria</span>
        </div>

        <div>
            <span class="aprobatoria">6 a 10</span>
            <span>Aprobatoria</span>
        </div>
    </section>

</main>

<div class="acciones-reporte">
    <button type="button" id="descargarPDF">
        Descargar en PDF
    </button>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Salir</button>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="{{ asset('js/reporte_calificaciones.js') }}"></script>

</body>
</html>

