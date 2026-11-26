<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Clave de Seguridad | Sistema Escolar</title>

    <link rel="stylesheet" href="{{ asset('css/clave_seguridad.css') }}">
</head>

<body>

    <main class="panel-busqueda">

        <h1>Consulta de Calificaciones</h1>

        <p>Ingresa la clave de seguridad del alumno.</p>

        <form action="{{ route('alumno.buscar') }}" method="POST">
            @csrf

            <label for="clave_seguridad">
                Clave de Seguridad
            </label>

            <input
                type="text"
                id="clave_seguridad"
                name="clave_seguridad"
                placeholder="Ejemplo: CLAVE001"
                value="{{ old('clave_seguridad') }}"
                required
            >

            <button type="submit">
                Buscar Alumno
            </button>
        </form>

        {{-- MODAL DE CLAVE INCORRECTA --}}

        @if(session('error_alumno'))

            <div id="modalError" class="modal-overlay">

                <div class="modal-contenido">

                    <div class="modal-icono">!</div>

                    <h2>Acceso no válido</h2>

                    <p>Clave de seguridad incorrecta.</p>

                    <button type="button" id="cerrarModal">
                        Intentar nuevamente
                    </button>

                </div>

            </div>

        @endif

        {{-- MENSAJES DE VALIDACIÓN --}}

        @if($errors->has('clave_seguridad'))

            <p class="mensaje-error">
                {{ $errors->first('clave_seguridad') }}
            </p>

        @endif

    </main>

    {{-- BOTÓN SALIR --}}

    <div class="botones">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn-salir">
                Salir
            </button>
        </form>

    </div>

    <script src="{{ asset('js/clave_seguridad.js') }}"></script>

</body>
</html>

