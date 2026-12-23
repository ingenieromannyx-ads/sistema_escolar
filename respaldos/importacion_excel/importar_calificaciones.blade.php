<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Importar calificaciones | SisteMÁS inteligentes MX</title>

    <link rel="stylesheet" href="{{ asset('css/panel_admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">

    <style>

        html {
            font-size: 62.5%;
            font-family: "Roboto";
        }

        .modulo-importacion {
            width: 100%;
            padding: 30px;
            color: #123b65;
        }

        .encabezado-importacion {
            margin-bottom: 25px;
        }

        .encabezado-importacion h2 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        .encabezado-importacion p {
            color: #666;
            font-size: 15px;
        }

        .tarjeta-importacion {
            max-width: 750px;
            margin: 25px auto;
            padding: 35px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
            text-align: center;
        }

        .icono-excel {
            font-size: 65px;
            color: #16834a;
            margin-bottom: 15px;
        }

        .tarjeta-importacion h3 {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .descripcion-importacion {
            color: #666;
            margin-bottom: 25px;
        }

        .etiqueta-archivo {
            display: block;
            text-align: left;
            margin-bottom: 10px;
            font-weight: bold;
        }

        #archivoExcel {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccd5df;
            border-radius: 8px;
            margin-bottom: 22px;
            background: #f8fafc;
        }

        .btn-importar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px;
            background: #147d46;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: .3s;
        }

        .btn-importar:hover {
            background: #0d6135;
        }

        .nota-importacion {
            display: flex;
            gap: 10px;
            text-align: left;
            padding: 15px;
            margin-top: 25px;
            background: #edf5ff;
            border-radius: 8px;
            color: #315779;
            font-size: 14px;
        }

        .nota-importacion ion-icon {
            font-size: 22px;
            flex-shrink: 0;
        }

        .mensaje-exito,
        .mensaje-error {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
        }

        .mensaje-exito {
            background: #e5f7ec;
            color: #176b38;
        }

        .mensaje-error {
            background: #fdeaea;
            color: #a32626;
        }

        .mensaje-exito ion-icon,
        .mensaje-error ion-icon {
            font-size: 24px;
            flex-shrink: 0;
        }

        @media (max-width: 600px) {
            .modulo-importacion {
                padding: 15px;
            }

            .tarjeta-importacion {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <main class="modulo-importacion">

        <div class="encabezado-importacion">
            <h2>Importar calificaciones desde Excel</h2>

            <p>
                Carga las calificaciones de los alumnos correspondientes
                al semestre que deseas registrar.
            </p>
        </div>

        <section class="tarjeta-importacion">

            <div class="icono-excel">
                <ion-icon name="document-text-outline"></ion-icon>
            </div>

            <h3>Seleccionar archivo Excel</h3>

            <p class="descripcion-importacion">
                El sistema identificará automáticamente el semestre
                mediante los encabezados del archivo.
            </p>

            @if(session('importacion_exitosa'))
                <div class="mensaje-exito">
                    <ion-icon name="checkmark-circle-outline"></ion-icon>
                    <span>{{ session('importacion_exitosa') }}</span>
                </div>
            @endif

            @if(session('error_importacion'))
                <div class="mensaje-error">
                    <ion-icon name="alert-circle-outline"></ion-icon>
                    <span>{{ session('error_importacion') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mensaje-error">
                    <ion-icon name="alert-circle-outline"></ion-icon>
                    <div>
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form
                action="{{ route('admin.calificaciones.importar') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <label for="archivoExcel" class="etiqueta-archivo">
                    Selecciona tu archivo:
                </label>

                <input
                    type="file"
                    name="archivo"
                    id="archivoExcel"
                    accept=".xlsx,.xls,.csv"
                    required
                >

                <button type="submit" class="btn-importar">
                    <ion-icon name="cloud-upload-outline"></ion-icon>
                    Importar calificaciones
                </button>

            </form>

            <div class="nota-importacion">
                <ion-icon name="information-circle-outline"></ion-icon>

                <span>
                    Importa un archivo por semestre. Los datos de los
                    demás semestres se conservarán durante la actualización.
                </span>
            </div>

        </section>

    </main>

    <script type="module"
        src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js">
    </script>

    <script nomodule
        src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js">
    </script>

</body>
</html>
