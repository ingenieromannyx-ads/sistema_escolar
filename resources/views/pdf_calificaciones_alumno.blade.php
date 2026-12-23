
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha de calificaciones</title>

    <style>
        @page {
            size: letter landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #243247;
            font-size: 10px;
            text-align: center;
        }

        .documento {
            width: 100%;
            margin: 0 auto;
        }

        .encabezado {
            text-align: center;
            margin-bottom: 18px;
        }

        .encabezado h1 {
            color: #173b67;
            font-size: 22px;
            margin: 0 0 5px;
        }

        .encabezado p {
            margin: 0;
            font-size: 11px;
            color: #64748b;
        }

        .titulo {
            font-size: 15px;
            font-weight: bold;
            margin: 15px 0;
            color: #173b67;
        }

        .datos {
            width: 85%;
            margin: 0 auto 20px;
            border-collapse: collapse;
        }

        .datos td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: center;
        }

        .datos strong {
            color: #173b67;
        }

        .tabla-calificaciones {
            width: 100%;
            margin: 0 auto;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .tabla-calificaciones th,
        .tabla-calificaciones td {
            border: 1px solid #cbd5e1;
            padding: 7px 3px;
            text-align: center;
        }

        .tabla-calificaciones th {
            background-color: #173b67;
            color: #ffffff;
            font-size: 9px;
        }

        .tabla-calificaciones td:first-child {
            font-weight: bold;
            text-align: left;
            padding-left: 7px;
            width: 125px;
        }

        .aprobada {
            background-color: #d1fae5;
            color: #166534;
            font-weight: bold;
        }

        .reprobada {
            background-color: #fee2e2;
            color: #b91c1c;
            font-weight: bold;
        }

        .promedio {
            margin-top: 18px;
            font-size: 12px;
            font-weight: bold;
            text-align: center;
        }

        .pie {
            margin-top: 25px;
            font-size: 9px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="documento">

    <div class="encabezado">
        <h1>SisteMÁS inteligentes MX</h1>
        <p>Sistema de administración y consulta de calificaciones</p>
    </div>

    <div class="titulo">
        FICHA ACADÉMICA DEL ALUMNO
    </div>

    <table class="datos">
        <tr>
            <td>
                <strong>Alumno:</strong>
                {{ $alumno->nombre }}
                {{ $alumno->apellido_paterno }}
                {{ $alumno->apellido_materno }}
            </td>

            <td>
                <strong>Grado:</strong>
                {{ $alumno->grado }}
            </td>

            <td>
                <strong>Grupo:</strong>
                {{ $alumno->grupo }}
            </td>
        </tr>
    </table>

    @php
        $materias = [
            'Español' => 'espanol',
            'Matemáticas' => 'matematicas',
            'Ciencias' => 'ciencias',
            'Formación Cívica' => 'formacion_civica',
            'Historia' => 'historia',
            'Geografía' => 'geografia',
            'Inglés' => 'ingles',
            'Educación Física' => 'educacion_fisica',
        ];
    @endphp

    <table class="tabla-calificaciones">
        <thead>
            <tr>
                <th>Materia</th>
                @for ($semestre = 1; $semestre <= 6; $semestre++)
                    <th>{{ $semestre }}° semestre</th>
                @endfor
            </tr>
        </thead>

        <tbody>
            @foreach ($materias as $nombreMateria => $campo)
                <tr>
                    <td>{{ $nombreMateria }}</td>

                    @for ($semestre = 1; $semestre <= 6; $semestre++)
                        @php
                            $columna = $campo . '_sem' . $semestre;
                            $calificacion = $alumno->$columna ?? null;
                        @endphp

                        @if ($calificacion !== null && $calificacion !== '')
                            <td class="{{ (float) $calificacion >= 6 ? 'aprobada' : 'reprobada' }}">
                                {{ $calificacion }}
                            </td>
                        @else
                            <td>—</td>
                        @endif
                    @endfor
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="promedio">
        Promedio general:
        {{ $alumno->promedio ?? '—' }}
    </div>

    <div class="pie">
        Documento generado por SisteMÁS inteligentes MX
    </div>

</div>

</body>
</html>
