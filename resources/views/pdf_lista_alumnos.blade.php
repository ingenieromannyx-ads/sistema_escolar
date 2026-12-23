<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Lista de alumnos</title>

    <style>
        @page {
            size: letter landscape;
            margin: 18px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111;
        }

        h2 {
            text-align: center;
            font-size: 17px;
            margin-bottom: 20px;
            color: #123b65;
        }

        .datos {
            width: 100%;
            margin-bottom: 15px;
            font-size: 12px;
        }

        .datos td {
            padding: 5px 10px 5px 0;
        }

        table.lista {
            width: 100%;
            border-collapse: collapse;
        }

        table.lista th,
        table.lista td {
            border: 1px solid #333;
            padding: 9px;
        }

        table.lista th {
            background-color: #dce6f1;
            text-align: left;
            font-weight: bold;
        }

        table.lista th:first-child,
table.lista td:first-child {
    width: 10%;
    text-align: center;
}

table.lista th:nth-child(2),
table.lista td:nth-child(2) {
    width: 35%;
}

table.lista th:last-child,
table.lista td:last-child {
    width: 55%;
}

        table.lista tbody td {
            height: 27px;
        }
    </style>
</head>

<body>

    <h2>LISTA DE ALUMNOS</h2>

    <table class="datos">
        <tr>
            <td>
                <strong>GRADO:</strong>
                {{ $gradoSeleccionado }}
            </td>

            <td>
                <strong>GRUPO:</strong>
                {{ $grupoSeleccionado }}
            </td>
        </tr>
    </table>

    <table class="lista">

        <thead>
            <tr>
    <th>N.º DE LISTA</th>
    <th>NOMBRE DEL ALUMN@</th>
    <th>OBSERVACIONES</th>
</tr>
        </thead>

        <tbody>
            @forelse($alumnos as $indice => $alumno)
    <tr>
        <td>{{ $indice + 1 }}</td>

        <td>
            {{ trim($alumno->apellido_paterno . ' ' . ($alumno->apellido_materno ?? '') . ' ' . $alumno->nombre) }}
        </td>

        <td></td>
    </tr>
@empty
    <tr>
        <td colspan="3">No se encontraron alumnos.</td>
    </tr>
@endforelse
        </tbody>

    </table>

</body>
</html>