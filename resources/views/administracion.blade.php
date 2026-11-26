<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo | SisteMÁS inteligentes</title>
    <link rel="stylesheet" href="{{ asset('css/administracion.css') }}">
    
</head>

<body>

<header>
    <div class="brand">
        <h1>SisteMÁS <span>inteligentes</span></h1>
        <p>Sistema Escolar | Administración</p>
    </div>

    <button class="theme-btn" onclick="toggleTheme()">
        🌙 / ☀️ Modo día/noche
    </button>
</header>

<main>

    <section class="welcome">
        <h2>Panel Administrativo</h2>
        <p>Bienvenido al centro de control del Sistema Escolar.</p>
    </section>

    <section class="dashboard">

        <div class="card">
            <div class="icon">📊</div>
            <h3>Importar Excel</h3>
            <p>Importa listas de alumnos y sus calificaciones mediante archivos Excel.</p>
            <a href="{{ url('/admin/importar') }}" class="action">
                Importar archivo
            </a>
        </div>

        <div class="card">
            <div class="icon">✉️</div>
            <h3>Enviar mensaje</h3>
            <p>Accede al apartado de comunicación para enviar avisos y mensajes.</p>
            <a href="{{ url('/admin/mensajes') }}" class="action green">
                Enviar mensaje
            </a>
        </div>

        <div class="card">
            <div class="icon">📋</div>
            <h3>Revisar datos</h3>
            <p>Consulta los registros de alumnos y revisa sus calificaciones escolares.</p>
            <a href="{{ url('/admin/datos') }}" class="action purple">
                Revisar datos
            </a>
        </div>

        <div class="card">
            <div class="icon">🚪</div>
            <h3>Cerrar sesión</h3>
            <p>Finaliza tu sesión administrativa de manera segura.</p>

           <form action="{{ route('logout') }}" method="POST" class="logout-form">
    @csrf
    <button type="submit" class="action red">Salir</button>
</form>
        </div>

    </section>

</main>

<footer>
    © SisteMÁS inteligentes | Sistema Escolar
</footer>

<script src="{{ asset('js/administracion.js') }}"></script>

</body>
</html>
