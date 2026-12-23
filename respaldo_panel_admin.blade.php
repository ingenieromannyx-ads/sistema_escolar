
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

            <a href="#" class="menu-item activo">
                <ion-icon name="home"></ion-icon>
                <span>Inicio</span>
            </a>

            <a href="#" class="menu-item">
                <ion-icon name="people"></ion-icon>
                <span>Alumnos</span>
            </a>

            <a href="#" class="menu-item">
                <ion-icon name="people"></ion-icon>
                <span>Profesores</span>
            </a>

            <a href="#" class="menu-item">
                <ion-icon name="checkbox"></ion-icon>
                <span>Calificaciones</span>
            </a>

            <a href="#" class="menu-item">
                <ion-icon name="bar-chart"></ion-icon>
                <span>Reportes</span>
            </a>

            <a href="#" class="menu-item">
                <ion-icon name="notifications"></ion-icon>
                <span>Avisos</span>
            </a>

            <a href="#" class="menu-item">
                <ion-icon name="archive-outline"></ion-icon>
                <span>Importar Excel</span>
            </a>

        </nav>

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

        <!-- SEIS TARJETAS -->
        <section class="seccion-tarjetas">

            <a href="#" class="tarjeta tarjeta-alumnos">
                <ion-icon name="people"></ion-icon>
                <h2>Alumnos</h2>
            </a>

            <a href="#" class="tarjeta tarjeta-profesores">
                <ion-icon name="school"></ion-icon>
                <h2>Profesores</h2>
            </a>

            <a href="#" class="tarjeta tarjeta-calificaciones">
                <ion-icon name="trending-up"></ion-icon>
                <h2>Calificaciones</h2>
            </a>

            <a href="#" class="tarjeta tarjeta-reportes">
                <ion-icon name="document-text"></ion-icon>
                <h2>Reportes</h2>
            </a>

            <a href="#" class="tarjeta tarjeta-avisos">
                <ion-icon name="notifications"></ion-icon>
                <h2>Avisos</h2>
            </a>

            <a href="#" class="tarjeta tarjeta-configuracion">
                <ion-icon name="archive-outline"></ion-icon>
                <h2>Importar Excel</h2>
            </a>

             <a href="#" class="tarjeta tarjeta-configuracion">
                <ion-icon name="list"></ion-icon>
                <h2>Generar Lista de Asistencia</h2>
            </a>

        </section>

    </main>

</div>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>

