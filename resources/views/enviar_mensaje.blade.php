<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar mensaje | Sistema Escolar</title>

    <link rel="stylesheet" href="{{ asset('css/enviar_mensaje.css') }}">
</head>
<body>

    <div class="contenedor">

        <header class="encabezado">
            <div class="logo">
                <h1>SisteMÁS inteligentes</h1>
                <span>Sistema Escolar</span>
            </div>
        </header>

        <main class="contenido">

            <div class="titulo">
                <h2>Enviar mensaje</h2>
                <p>Redacta y envía un correo electrónico</p>
            </div>

            @if(session('correo_error'))
                <div class="mensaje-error">
                    {{ session('correo_error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mensaje-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form id="formularioCorreo"
                  action="{{ route('enviar.mensaje.procesar') }}"
                  method="POST">

                @csrf

                <div class="campo">
                    <label for="correoDe">De:</label>
                    <input
                        type="email"
                        id="correoDe"
                        value="{{ config('mail.from.address') }}"
                        readonly
                    >
                </div>

                <div class="campo">
                    <label for="correoPara">Para:</label>
                    <input
                        type="email"
                        id="correoPara"
                        name="correoPara"
                        placeholder="Escribe el correo del destinatario"
                        value="{{ old('correoPara') }}"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="mensaje">Mensaje:</label>
                    <textarea
                        id="mensaje"
                        name="mensaje"
                        placeholder="Escribe aquí el contenido de tu mensaje..."
                        required
                    >{{ old('mensaje') }}</textarea>
                </div>

                <button type="submit" class="btn-enviar">
                    ✉ Enviar correo
                </button>

            </form>

            <a href="{{ route('administracion') }}" class="btn-salir">
                Salir
            </a>

        </main>

    </div>

    <!-- Ventana modal -->
    <div id="modalConfirmacion" class="modal"
         style="{{ session('correo_enviado') ? 'display: flex;' : '' }}">

        <div class="modal-contenido">

            <div class="icono-exito">✓</div>

            <h2>¡Enviado correctamente!</h2>

            <p>Tu mensaje ha sido enviado correctamente.</p>

            <button id="btnAceptar" class="btn-aceptar">
                Aceptar
            </button>

        </div>
    </div>

    <script src="{{ asset('js/enviar_mensaje.js') }}"></script>

</body>
</html>
```