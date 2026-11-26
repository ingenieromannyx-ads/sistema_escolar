<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sisteMÁS inteligentes</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/font.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <h2 class="logo">Sistema Escolar</h2>
        <nav class="nav navigation">
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Services</a>
            <a href="#">Contact</a>
            <button class="btnlogin_popup">Acceso/Registro</button>
        </nav>
    </header>

    <!-- FORMULARIOS -->
    <div class="wrapper {{ session('usuario_duplicado') ? 'active' : '' }}">

        <span class="icon_close">
            <ion-icon name="close"></ion-icon>
        </span>

        <!-- FORMULARIO DE LOGIN -->
        <div class="form_box login">
            <h2>Iniciar Sesión</h2>

            <form action="{{ route('login.procesar') }}" method="POST">
                @csrf

                <div class="input_box">
                    <span class="icon">
                        <ion-icon name="person-circle"></ion-icon>
                    </span>

                    <input type="text"
                           name="login_usuario"
                           id="login_usuario"
                           value="{{ old('login_usuario') }}"
                           required>

                    <label for="login_usuario">Usuario</label>
                </div>

                <div class="input_box">
                    <span class="icon">
                        <ion-icon name="lock-closed"></ion-icon>
                    </span>

                    <input type="password"
                           name="login_password"
                           id="login_password"
                           required>

                    <label for="login_password">Contraseña</label>
                </div>

                <button type="submit" class="btn">Entrar</button>

                <div class="login_register">
                    <p>¿No estás registrado?
                        <a href="#" class="register_link">Registrarse</a>
                    </p>
                </div>
            </form>
        </div>

        <!-- FORMULARIO DE REGISTRO -->
        <div class="form_box register">
            <h2>Registro</h2>

            <form action="{{ route('registro.guardar') }}" method="POST">
                @csrf

                <div class="input_box">
                    <span class="icon">
                        <ion-icon name="person-circle"></ion-icon>
                    </span>

                    <input type="text"
                           name="registro_usuario"
                           id="registro_usuario"
                           maxlength="50"
                           value="{{ old('registro_usuario') }}"
                           required>

                    <label for="registro_usuario">Usuario</label>
                </div>

                <div class="input_box">
                    <span class="icon">
                        <ion-icon name="lock-closed"></ion-icon>
                    </span>

                    <input type="password"
                           name="registro_password"
                           id="registro_password"
                           minlength="8"
                           required>

                    <label for="registro_password">Contraseña</label>
                </div>

                <div class="input_box selector-rol">
                    <span class="icon">
                        <ion-icon name="people-circle"></ion-icon>
                    </span>

                    <select name="rol" id="rol" required>
                        <option value="" disabled {{ old('rol') ? '' : 'selected' }}>
                            Selecciona tu tipo de usuario
                        </option>

                        <option value="tutor" {{ old('rol') == 'tutor' ? 'selected' : '' }}>
                            Tutor del alumno
                        </option>

                        <option value="administrador" {{ old('rol') == 'administrador' ? 'selected' : '' }}>
                            Administrador
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn">Registrarse</button>

                <div class="login_register">
                    <p>¿Ya estás registrado?
                        <a href="#" class="login_link">Iniciar Sesión</a>
                    </p>
                </div>
            </form>
        </div>

    </div>

    <!-- MODAL: REGISTRO EXITOSO -->
    @if(session('registro_exitoso'))
    <div class="modal_overlay" id="modalRegistro">
        <div class="modal_contenido">

            <div class="modal_icono">✓</div>

            <h2>¡REGISTRO EXITOSO!</h2>

            <p>
                Tu cuenta ha sido creada correctamente.
                Ya puedes iniciar sesión.
            </p>

            <button type="button" id="btnAceptarModal">
                ACEPTAR
            </button>

        </div>
    </div>
    @endif

    <!-- MODAL: REGISTRO NO EXITOSO -->
    @if(session('registro_no_exitoso'))
    <div class="modal_overlay" id="modalRegistroError">
        <div class="modal_contenido">

            <div class="modal_icono" style="background:#dc3545">
                ✕
            </div>

            <h2>¡REGISTRO NO EXITOSO!</h2>

            <p>
                No fue posible completar tu registro.

                @if ($errors->any())
                    <br><br>
                    <strong>{{ $errors->first() }}</strong>
                @else
                    <br>
                    Verifica tus datos e inténtalo nuevamente.
                @endif
            </p>

            <button type="button" id="btnAceptarRegistroError">
                ACEPTAR
            </button>

        </div>
    </div>
    @endif

    <!-- MODAL: USUARIO DUPLICADO -->
    @if(session('usuario_duplicado'))
    <div class="modal_overlay" id="modalUsuarioDuplicado">
        <div class="modal_contenido">

            <div class="modal_icono" style="background:#dc3545">
                !
            </div>

            <h2>¡EL USUARIO YA EXISTE!</h2>

            <p>
                Este nombre de usuario ya está registrado.
                <br><br>
                Por favor, elige otro nombre de usuario.
            </p>

            <button type="button" id="btnCerrarUsuarioDuplicado">
                ELEGIR OTRO USUARIO
            </button>

        </div>
    </div>
    @endif

    <!-- MODAL: ERROR DE LOGIN -->
    @if(session('login_error'))
    <div class="modal_overlay" id="modalLoginError">
        <div class="modal_contenido">

            <div class="modal_icono" style="background:#dc3545">
                !
            </div>

            <h2>Acceso denegado</h2>

            <p>Usuario o contraseña incorrectos.</p>

            <button type="button" id="btnCerrarError">
                ACEPTAR
            </button>

        </div>
    </div>
    @endif

    <!-- SCRIPTS -->
    <script src="{{ asset('js/login.js') }}"></script>

    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>

    <!-- REGISTRO EXITOSO -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const boton = document.getElementById('btnAceptarModal');
            const modal = document.getElementById('modalRegistro');

            if (boton && modal) {
                boton.addEventListener('click', function () {
                    modal.style.display = 'none';

                    const enlaceLogin = document.querySelector('.login_link');

                    if (enlaceLogin) {
                        enlaceLogin.click();
                    }
                });
            }
        });
    </script>

    <!-- ERROR DE LOGIN -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const boton = document.getElementById('btnCerrarError');
            const modal = document.getElementById('modalLoginError');

            if (boton && modal) {
                boton.addEventListener('click', function () {
                    modal.style.display = 'none';
                });
            }
        });
    </script>

    <!-- ERROR DE REGISTRO -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const boton = document.getElementById('btnAceptarRegistroError');
            const modal = document.getElementById('modalRegistroError');

            if (boton && modal) {
                boton.addEventListener('click', function () {
                    modal.style.display = 'none';
                });
            }
        });
    </script>

    <!-- USUARIO DUPLICADO -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const boton = document.getElementById('btnCerrarUsuarioDuplicado');
            const modal = document.getElementById('modalUsuarioDuplicado');
            const usuario = document.getElementById('registro_usuario');

            if (boton && modal) {
                boton.addEventListener('click', function () {
                    modal.style.display = 'none';

                    if (usuario) {
                        usuario.focus();
                        usuario.select();
                    }
                });
            }
        });
    </script>

</body>

</html>
