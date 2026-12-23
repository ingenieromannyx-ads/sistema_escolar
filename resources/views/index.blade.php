<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sisteMÁS inteligentesMX</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    
</head>
<body>
    <!--Encabezado-->
    <header>
        <h2 class="logo">sisteMÁS inteligentesMX</h2>
        <div class="buttons">
        <button class="btnEntrar">Entrar</button>
        <button class="btnRegistrar">Registrarse</button>
        </div>
    </header>

    <!--Ventana Entrar-->
    <div class="wrapper">
        <span class="icon_close"><ion-icon name="close"></ion-icon></span>
        <div class="form_box login">
            <h2>Entrar</h2>
            <form action="{{ route('entrar') }}" method="POST">
    @csrf
                <div class="input_box">
                    <span class="icon"><ion-icon name="person-circle-outline"></ion-icon></span>
                    <input type="text" name="usuario" required>
                    <label for="">Usuario</label>
                </div>
                <div class="input_box">
                    <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                    <input type="password" name="contrasena" required>
                    <label for="">Contraseña</label>
                </div>
                <button type="submit" class="btn_entrar">Entrar</button>
            </form>
        </div>
    
        <!--Ventana Registro-->
        
        <div class="form_box register">
    <h2>Registro</h2>

    <form action="{{ route('registro') }}" method="POST">
        @csrf

        <div class="input_box">
            <span class="icon">
                <ion-icon name="person-circle-outline"></ion-icon>
            </span>
            <input type="text" name="usuario" required maxlength="50" autocomplete="username">
            <label>Usuario</label>
        </div>

        <div class="input_box">
            <span class="icon">
                <ion-icon name="lock-closed"></ion-icon>
            </span>
            <input type="password" name="contrasena" required minlength="8" autocomplete="new-password">
            <label>Contraseña</label>
        </div>

        <div class="input_box">
            <select id="rol" name="rol" required>
                <option value="" disabled selected>Elija un rol</option>
                <option value="administrador">Administrador</option>
                <option value="tutor">Tutor del Alumn@</option>
            </select>
        </div>

        <button type="submit" class="btn_registro">Registro</button>
    </form>
    </div>
</div>

    <!-- MODAL DE RESPUESTA DEL REGISTRO -->
    @if (session('registro_exitoso') || $errors->any())
        <div class="modal_respuesta" id="modalRespuesta">
            <div class="modal_respuesta_contenido">

                @if (session('registro_exitoso'))
                    <h2>¡Registro exitoso!</h2>
                    <p>{{ session('registro_exitoso') }}</p>
                @else
                    <h2>Error de registro</h2>
                    <p>{{ $errors->first() }}</p>
                @endif

                <button type="button" id="cerrarModalRespuesta">
                    Aceptar
                </button>

            </div>
        </div>
    @endif

    <script src="{{ asset('js/script.js') }}"></script>
    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>

</body>
</html>