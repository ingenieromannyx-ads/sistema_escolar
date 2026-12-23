<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administración Escolar | SisteMÁS inteligentes MX</title>

    <link rel="stylesheet" href="{{ asset('css/panel_admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>

<body>

<div class="panel">

    <!-- BARRA LATERAL -->
    <aside class="sidebar" id="sidebar">

        <div class="logo">
            <img src="{{ asset('img/logo.png') }}" alt="SisteMÁS inteligentes MX">
        </div>

        <nav class="menu">

            <a href="#" class="menu-item activo" data-seccion="inicio">
                <ion-icon name="home"></ion-icon>
                <span>Inicio</span>
            </a>

            <a href="#" class="menu-item" data-seccion="alumnos">
                <ion-icon name="people"></ion-icon>
                <span>Listas Alumnos</span>
            </a>

            <a href="#" class="menu-item" data-seccion="profesores">
                <ion-icon name="people"></ion-icon>
                <span>Profesores</span>
            </a>

            <a href="#" class="menu-item" data-seccion="calificaciones">
                <ion-icon name="checkbox"></ion-icon>
                <span>Calificaciones</span>
            </a>

            <a href="#" class="menu-item" data-seccion="correos">
                <ion-icon name="mail"></ion-icon>
                <span>Enviar Mensajes</span>
            </a>

            <a href="#" class="menu-item" data-seccion="avisos">
                <ion-icon name="reader"></ion-icon>
                <span>Oficios Escolares</span>
            </a>

            <a href="#" class="menu-item" data-seccion="importar">
                <ion-icon name="archive"></ion-icon>
                <span>Importar Excel</span>
            </a>

        </nav>

                <!-- BOTÓN MODO CLARO Y OSCURO -->
        <div class="cambiar-tema">
            <button type="button" id="btnTema" class="btn-tema">
                <ion-icon name="moon-outline" id="iconoTema"></ion-icon>
                <span id="textoTema">Modo oscuro</span>
            </button>
        </div>

    </aside>

    <!-- BOTÓN PARA ABRIR EL MENÚ -->
<button type="button" class="btn_menu" id="btnMenu" aria-label="Abrir menú" aria-expanded="false">
    <ion-icon name="menu-outline"></ion-icon>
</button>

<!-- FONDO PARA CERRAR EL MENÚ -->
<div class="fondo_menu" id="fondoMenu"></div>

    <!-- ÁREA PRINCIPAL -->
    <main class="contenido">

        <!-- ENCABEZADO -->
        <header class="encabezado">

            <div class="titulo-panel">

                <ion-icon name="shield-checkmark"></ion-icon>

                <h1>Administración Escolar</h1>

            </div>

         
<div class="usuario">
    <ion-icon name="person-circle"></ion-icon>
    <span>Administrador</span>

    <form action="{{ route('salir') }}" method="POST">
        @csrf
        <button type="submit" class="btn_cerrar_sesion">
            <ion-icon name="log-out-outline"></ion-icon>
            Cerrar sesión
        </button>
    </form>
</div>


        </header>

        <!-- ÁREA DE TRABAJO -->
<section class="area-trabajo">

    <div class="contenido-seccion" id="contenidoSeccion">

        <ion-icon name="home-outline"></ion-icon>
        <h2>Bienvenido a sisteMÁS inteligentesMX</h2>
        <p>Selecciona una opción del menú lateral para comenzar.</p>

    </div>

</section>

    </main>

</div>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>

