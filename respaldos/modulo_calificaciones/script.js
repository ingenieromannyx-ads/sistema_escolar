const wrapper = document.querySelector('.wrapper');
const btnEntrar = document.querySelector('.btnEntrar');
const btnRegistrar = document.querySelector('.btnRegistrar');
const iconClose = document.querySelector('.icon_close');

// Abrir modal en pestaña de Entrar
btnEntrar?.addEventListener('click', () => {
    wrapper?.classList.add('active-popup');
    wrapper?.classList.remove('active');
});

// Abrir modal en pestaña de Registro
btnRegistrar?.addEventListener('click', () => {
    wrapper?.classList.add('active-popup', 'active');
});

// Cerrar modal
iconClose?.addEventListener('click', () => {
    wrapper?.classList.remove('active-popup', 'active');
});

// Cerrar modal de respuesta del registro
const modalRespuesta = document.querySelector('#modalRespuesta');
const cerrarModalRespuesta = document.querySelector('#cerrarModalRespuesta');

cerrarModalRespuesta?.addEventListener('click', () => {
    modalRespuesta?.classList.add('contenido_oculto');
});


// MENÚ LATERAL DESPLEGABLE
const btnMenu = document.querySelector('#btnMenu');
const sidebar = document.querySelector('#sidebar');
const fondoMenu = document.querySelector('#fondoMenu');

btnMenu?.addEventListener('click', () => {
    const abierto = sidebar.classList.toggle('menu-abierto');

    fondoMenu.classList.toggle('menu-visible', abierto);

    btnMenu.setAttribute('aria-expanded', abierto);

    btnMenu.innerHTML = abierto
        ? '<ion-icon name="close-outline"></ion-icon>'
        : '<ion-icon name="menu-outline"></ion-icon>';
});

// Cerrar al pulsar fuera del menú
fondoMenu?.addEventListener('click', cerrarMenu);

// Cerrar al seleccionar una opción
sidebar?.querySelectorAll('.menu-item').forEach(item => {
    item.addEventListener('click', cerrarMenu);
});

function cerrarMenu() {
    sidebar?.classList.remove('menu-abierto');
    fondoMenu?.classList.remove('menu-visible');

    btnMenu?.setAttribute('aria-expanded', 'false');

    if (btnMenu) {
        btnMenu.innerHTML = '<ion-icon name="menu-outline"></ion-icon>';
    }
}

// Cerrar con la tecla Escape
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        cerrarMenu();
    }
});

// NAVEGACIÓN ENTRE SECCIONES DEL PANEL
const enlacesMenu = document.querySelectorAll('.menu-item[data-seccion]');
const contenidoSeccion = document.querySelector('#contenidoSeccion');

const secciones = {
    inicio: `
        <ion-icon name="home-outline"></ion-icon>
        <h2>Bienvenido a SisteMÁS inteligentes MX</h2>
        <p>Selecciona una opción del menú lateral para comenzar.</p>
    `,
    alumnos: `
        <ion-icon name="people-outline"></ion-icon>
        <h2>Alumnos</h2>
        <p>Administración de alumnos.</p>
    `,
    profesores: `
        <ion-icon name="school-outline"></ion-icon>
        <h2>Profesores</h2>
        <p>Administración de profesores.</p>
    `,
    calificaciones: `
        <ion-icon name="checkbox-outline"></ion-icon>
        <h2>Calificaciones</h2>
        <p>Administración de calificaciones.</p>
    `,
    correos: `
        <ion-icon name="mail"></ion-icon>
        <h2>Enviar Mensajes</h2>
        <p>Redacta y Envía un Correo Electrónico.</p>
    `,
    avisos: `
        <ion-icon name="notifications-outline"></ion-icon>
        <h2>Avisos</h2>
        <p>Administración de avisos.</p>
    `,
    importar: `
        <ion-icon name="archive-outline"></ion-icon>
        <h2>Importar Excel</h2>
        <p>Importación de información escolar.</p>
    `
};

enlacesMenu.forEach(enlace => {
    enlace.addEventListener('click', (event) => {
        event.preventDefault();

        const seccion = enlace.dataset.seccion;

        if (!secciones[seccion] || !contenidoSeccion) return;

       if (seccion === 'importar' || seccion === 'correos') {

    const ruta = seccion === 'importar'
        ? '/admin/calificaciones/importar/contenido'
        : '/admin/mensajes/contenido';

    fetch(ruta)
        .then(response => {
            if (!response.ok) {
                throw new Error('No se pudo cargar la vista.');
            }

            return response.text();
        })
        .then(html => {
            contenidoSeccion.innerHTML = html;
        })
        .catch(error => {
            contenidoSeccion.innerHTML = `
                <p>Error al cargar la sección.</p>
            `;
            console.error(error);
        });

} else {
    contenidoSeccion.innerHTML = secciones[seccion];
}

        enlacesMenu.forEach(item => item.classList.remove('activo'));
        enlace.classList.add('activo');

        cerrarMenu();
    });
});

// CAMBIAR ENTRE MODO CLARO Y OSCURO
const btnTema = document.querySelector('#btnTema');
const iconoTema = document.querySelector('#iconoTema');
const textoTema = document.querySelector('#textoTema');

function actualizarTema(oscuro) {
    document.body.classList.toggle('tema-oscuro', oscuro);

    if (iconoTema && textoTema) {
        iconoTema.setAttribute(
            'name',
            oscuro ? 'sunny-outline' : 'moon-outline'
        );

        textoTema.textContent = oscuro
            ? 'Modo claro'
            : 'Modo oscuro';
    }
}

// Recuperar el tema elegido anteriormente
const temaGuardado = localStorage.getItem('temaPanel');

actualizarTema(temaGuardado === 'oscuro');

// Cambiar el tema al pulsar el botón
btnTema?.addEventListener('click', () => {
    const oscuro = !document.body.classList.contains('tema-oscuro');

    actualizarTema(oscuro);

    localStorage.setItem(
        'temaPanel',
        oscuro ? 'oscuro' : 'claro'
    );
});

// IMPORTACIÓN DE CALIFICACIONES DESDE EL PANEL
document.addEventListener('submit', async function (event) {

    const formulario = event.target;

    if (formulario.id !== 'formImportacion') return;

    event.preventDefault();

    const boton = formulario.querySelector('.btn-importar');
    const modal = document.getElementById('modalImportacion');
    const titulo = document.getElementById('tituloModalImportacion');
    const mensaje = document.getElementById('mensajeModalImportacion');
    const icono = document.getElementById('iconoModalImportacion');

    boton.disabled = true;
    boton.textContent = 'Importando...';

    try {
        const respuesta = await fetch(formulario.action, {
            method: 'POST',
            body: new FormData(formulario),
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(resultado.mensaje || 'Error al importar.');
        }

        titulo.textContent = 'Importación correcta';
        mensaje.textContent = resultado.mensaje;
        icono.innerHTML = '<ion-icon name="checkmark-circle-outline"></ion-icon>';
        icono.classList.remove('modal-error');

        formulario.reset();

    } catch (error) {
        titulo.textContent = 'Error al importar';
        mensaje.textContent = error.message;
        icono.innerHTML = '<ion-icon name="alert-circle-outline"></ion-icon>';
        icono.classList.add('modal-error');

    } finally {
        modal.classList.add('modal-visible');

        boton.disabled = false;
        boton.innerHTML = '<ion-icon name="cloud-upload-outline"></ion-icon> Importar calificaciones';
    }
});

// CERRAR MODAL DE IMPORTACIÓN
document.addEventListener('click', function (event) {
    if (event.target.closest('#cerrarModalImportacion')) {
        document.getElementById('modalImportacion')
            ?.classList.remove('modal-visible');
    }
});

// ENVÍO DE CORREOS INSTITUCIONALES
document.addEventListener('submit', async function (event) {

    const formulario = event.target;

    if (formulario.id !== 'formEnviarCorreo') return;

    event.preventDefault();

    const boton = formulario.querySelector('.btn-enviar-correo');

    const modal = document.getElementById('modalRespuestaCorreo');
    const titulo = document.getElementById('tituloRespuestaCorreo');
    const mensaje = document.getElementById('mensajeRespuestaCorreo');
    const icono = document.getElementById('iconoRespuestaCorreo');

    boton.disabled = true;
    boton.textContent = 'Enviando...';

    try {

        const respuesta = await fetch('/admin/mensajes/enviar', {
            method: 'POST',
            body: new FormData(formulario),
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(resultado.mensaje || 'No fue posible enviar el correo.');
        }

        titulo.textContent = '¡Correo enviado correctamente!';
        mensaje.textContent = resultado.mensaje;

        icono.innerHTML = '<ion-icon name="checkmark-circle-outline"></ion-icon>';
        icono.className = 'icono-respuesta-correo exito';

        formulario.reset();

    } catch (error) {

        titulo.textContent = 'Error al enviar el correo';
        mensaje.textContent = error.message;

        icono.innerHTML = '<ion-icon name="alert-circle-outline"></ion-icon>';
        icono.className = 'icono-respuesta-correo error';

    } finally {

        modal.classList.add('modal-visible');

        boton.disabled = false;
        boton.innerHTML = '<ion-icon name="mail-outline"></ion-icon> Enviar correo';

    }

});

// CERRAR MODAL DE RESPUESTA DEL CORREO
document.addEventListener('click', function (event) {

    if (event.target.closest('#cerrarModalCorreo')) {

        document.getElementById('modalRespuestaCorreo')
            ?.classList.remove('modal-visible');

    }

});