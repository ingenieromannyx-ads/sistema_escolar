<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importar Excel | SisteMÁS inteligentes</title>
    <link rel="stylesheet" href="{{ asset('css/admin_importar.css') }}">
</head>
<body>

    <header>
        <h1>SisteMÁS <span>inteligentes</span></h1>
        <p>Sistema Escolar | Importación de alumnos</p>
    </header>

    <main>
        <section class="panel">
            <div class="icon">📊</div>

            <h2>Importar archivo Excel</h2>

            <p>
                Selecciona el archivo Excel que contiene los datos
                y las calificaciones de los alumnos.
            </p>

            @if(session('importacion_exitosa'))
                <div class="mensaje exito">
                    {{ session('importacion_exitosa') }}
                </div>
            @endif

            @if(session('importacion_error'))
                <div class="mensaje error">
                    {{ session('importacion_error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mensaje error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.importar.procesar') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <label for="archivo">Selecciona tu archivo:</label>

                <input
                    type="file"
                    name="archivo"
                    id="archivo"
                    accept=".xlsx,.xls,.csv"
                    required
                >

                <button type="submit">
                    Importar alumnos
                </button>
            </form>

            <a href="{{ route('administracion') }}" class="volver">
                ← Volver al panel administrativo
            </a>
        </section>
    </main>

    <footer>
        © SisteMÁS inteligentes | Sistema Escolar
    </footer>

</body>
</html>
