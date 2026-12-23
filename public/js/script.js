const wrapper = document.querySelector(".wrapper");
const btnEntrar = document.querySelector(".btnEntrar");
const btnRegistrar = document.querySelector(".btnRegistrar");
const iconClose = document.querySelector(".icon_close");

// Abrir modal en pestaña de Entrar
btnEntrar?.addEventListener("click", () => {
    wrapper?.classList.add("active-popup");
    wrapper?.classList.remove("active");
});

// Abrir modal en pestaña de Registro
btnRegistrar?.addEventListener("click", () => {
    wrapper?.classList.add("active-popup", "active");
});

// Cerrar modal
iconClose?.addEventListener("click", () => {
    wrapper?.classList.remove("active-popup", "active");
});

// Cerrar modal de respuesta del registro
const modalRespuesta = document.querySelector("#modalRespuesta");
const cerrarModalRespuesta = document.querySelector("#cerrarModalRespuesta");

cerrarModalRespuesta?.addEventListener("click", () => {
    modalRespuesta?.classList.add("contenido_oculto");
});

// MENÚ LATERAL DESPLEGABLE
const btnMenu = document.querySelector("#btnMenu");
const sidebar = document.querySelector("#sidebar");
const fondoMenu = document.querySelector("#fondoMenu");

btnMenu?.addEventListener("click", () => {
    const abierto = sidebar.classList.toggle("menu-abierto");

    fondoMenu.classList.toggle("menu-visible", abierto);

    btnMenu.setAttribute("aria-expanded", abierto);

    btnMenu.innerHTML = abierto
        ? '<ion-icon name="close-outline"></ion-icon>'
        : '<ion-icon name="menu-outline"></ion-icon>';
});

// Cerrar al pulsar fuera del menú
fondoMenu?.addEventListener("click", cerrarMenu);

// Cerrar al seleccionar una opción
sidebar?.querySelectorAll(".menu-item").forEach((item) => {
    item.addEventListener("click", cerrarMenu);
});

function cerrarMenu() {
    sidebar?.classList.remove("menu-abierto");
    fondoMenu?.classList.remove("menu-visible");

    btnMenu?.setAttribute("aria-expanded", "false");

    if (btnMenu) {
        btnMenu.innerHTML = '<ion-icon name="menu-outline"></ion-icon>';
    }
}

// Cerrar con la tecla Escape
document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
        cerrarMenu();
    }
});

// NAVEGACIÓN ENTRE SECCIONES DEL PANEL
const enlacesMenu = document.querySelectorAll(".menu-item[data-seccion]");
const contenidoSeccion = document.querySelector("#contenidoSeccion");

const secciones = {
    inicio: `
        <ion-icon name="home-outline"></ion-icon>
        <h2>Bienvenido a SisteMÁS inteligentes MX</h2>
        <p>Selecciona una opción del menú lateral para comenzar.</p>
    `,
    alumnos: `
    <div class="tarjeta-seccion-alumnos">
        <ion-icon name="people-outline"></ion-icon>
        <h2>Alumnos</h2>
        <p>Administración de alumnos.</p>

        <button type="button" id="btnListaAlumnos" class="btn-lista-alumnos">
            <ion-icon name="list-outline"></ion-icon>
            Lista de alumnos
        </button>
    </div>

    <div id="espacioListaAlumnos"></div>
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
    `,
};

enlacesMenu.forEach((enlace) => {
    enlace.addEventListener("click", (event) => {
        event.preventDefault();

        const seccion = enlace.dataset.seccion;

        if (!secciones[seccion] || !contenidoSeccion) return;

        if (
            seccion === "importar" ||
            seccion === "correos" ||
            seccion === "calificaciones" ||
            seccion === "profesores"
        ) {
            const rutas = {
                importar: "/admin/calificaciones/importar/contenido",
                correos: "/admin/mensajes/contenido",
                calificaciones: "/admin/calificaciones/contenido",
                profesores: "/admin/profesores/contenido",
            };
            fetch(rutas[seccion])
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("No se pudo cargar la vista.");
                    }

                    return response.text();
                })
                .then((html) => {
                    contenidoSeccion.innerHTML = html;
                })
                .catch((error) => {
                    contenidoSeccion.innerHTML = `
                        <p>Error al cargar la sección.</p>
                    `;
                    console.error(error);
                });
        } else {
            contenidoSeccion.innerHTML = secciones[seccion];
        }

        enlacesMenu.forEach((item) => item.classList.remove("activo"));
        enlace.classList.add("activo");

        cerrarMenu();
    });
});

// CAMBIAR ENTRE MODO CLARO Y OSCURO
const btnTema = document.querySelector("#btnTema");
const iconoTema = document.querySelector("#iconoTema");
const textoTema = document.querySelector("#textoTema");

function actualizarTema(oscuro) {
    document.body.classList.toggle("tema-oscuro", oscuro);

    if (iconoTema && textoTema) {
        iconoTema.setAttribute(
            "name",
            oscuro ? "sunny-outline" : "moon-outline",
        );

        textoTema.textContent = oscuro ? "Modo claro" : "Modo oscuro";
    }
}

// Recuperar el tema elegido anteriormente
const temaGuardado = localStorage.getItem("temaPanel");

actualizarTema(temaGuardado === "oscuro");

// Cambiar el tema al pulsar el botón
btnTema?.addEventListener("click", () => {
    const oscuro = !document.body.classList.contains("tema-oscuro");

    actualizarTema(oscuro);

    localStorage.setItem("temaPanel", oscuro ? "oscuro" : "claro");
});

// IMPORTACIÓN DE CALIFICACIONES DESDE EL PANEL
document.addEventListener("submit", async function (event) {
    const formulario = event.target;

    if (formulario.id !== "formImportacion") return;

    event.preventDefault();

    const boton = formulario.querySelector(".btn-importar");
    const modal = document.getElementById("modalImportacion");
    const titulo = document.getElementById("tituloModalImportacion");
    const mensaje = document.getElementById("mensajeModalImportacion");
    const icono = document.getElementById("iconoModalImportacion");

    boton.disabled = true;
    boton.textContent = "Importando...";

    try {
        const respuesta = await fetch(formulario.action, {
            method: "POST",
            body: new FormData(formulario),
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(resultado.mensaje || "Error al importar.");
        }

        titulo.textContent = "Importación correcta";
        mensaje.textContent = resultado.mensaje;
        icono.innerHTML =
            '<ion-icon name="checkmark-circle-outline"></ion-icon>';
        icono.classList.remove("modal-error");

        formulario.reset();
    } catch (error) {
        titulo.textContent = "Error al importar";
        mensaje.textContent = error.message;
        icono.innerHTML = '<ion-icon name="alert-circle-outline"></ion-icon>';
        icono.classList.add("modal-error");
    } finally {
        modal.classList.add("modal-visible");

        boton.disabled = false;
        boton.innerHTML =
            '<ion-icon name="cloud-upload-outline"></ion-icon> Importar calificaciones';
    }
});

// CERRAR MODAL DE IMPORTACIÓN
document.addEventListener("click", function (event) {
    if (event.target.closest("#cerrarModalImportacion")) {
        document
            .getElementById("modalImportacion")
            ?.classList.remove("modal-visible");
    }
});

// ENVÍO DE CORREOS INSTITUCIONALES
document.addEventListener("submit", async function (event) {
    const formulario = event.target;

    if (formulario.id !== "formEnviarCorreo") return;

    event.preventDefault();

    const boton = formulario.querySelector(".btn-enviar-correo");

    const modal = document.getElementById("modalRespuestaCorreo");
    const titulo = document.getElementById("tituloRespuestaCorreo");
    const mensaje = document.getElementById("mensajeRespuestaCorreo");
    const icono = document.getElementById("iconoRespuestaCorreo");

    boton.disabled = true;
    boton.textContent = "Enviando...";

    try {
        const respuesta = await fetch("/admin/mensajes/enviar", {
            method: "POST",
            body: new FormData(formulario),
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(
                resultado.mensaje || "No fue posible enviar el correo.",
            );
        }

        titulo.textContent = "¡Correo enviado correctamente!";
        mensaje.textContent = resultado.mensaje;

        icono.innerHTML =
            '<ion-icon name="checkmark-circle-outline"></ion-icon>';
        icono.className = "icono-respuesta-correo exito";

        formulario.reset();
    } catch (error) {
        titulo.textContent = "Error al enviar el correo";
        mensaje.textContent = error.message;

        icono.innerHTML = '<ion-icon name="alert-circle-outline"></ion-icon>';
        icono.className = "icono-respuesta-correo error";
    } finally {
        modal.classList.add("modal-visible");

        boton.disabled = false;
        boton.innerHTML =
            '<ion-icon name="mail-outline"></ion-icon> Enviar correo';
    }
});

// CERRAR MODAL DE RESPUESTA DEL CORREO
document.addEventListener("click", function (event) {
    if (event.target.closest("#cerrarModalCorreo")) {
        document
            .getElementById("modalRespuestaCorreo")
            ?.classList.remove("modal-visible");
    }
});

// BÚSQUEDA DE ALUMNOS Y CONSULTA AUTOMÁTICA DE CALIFICACIONES
document.addEventListener("click", async function (event) {
    if (!event.target.closest("#btnBuscarAlumnoCalificaciones")) return;

    const input = document.getElementById("buscarAlumnoCalificaciones");
    const resultados = document.getElementById(
        "resultadosBusquedaCalificaciones",
    );
    const areaCalificaciones = document.getElementById(
        "areaResultadosCalificaciones",
    );

    if (!input || !resultados || !areaCalificaciones) return;

    const nombre = input.value.trim();

    if (!nombre) {
        resultados.style.display = "block";
        resultados.textContent =
            "Escribe el nombre del alumno para realizar la búsqueda.";
        areaCalificaciones.style.display = "none";
        return;
    }

    resultados.style.display = "block";
    resultados.textContent = "Buscando alumno...";
    areaCalificaciones.style.display = "none";

    try {
        const respuesta = await fetch(
            "/admin/calificaciones/buscar?nombre=" + encodeURIComponent(nombre),
            {
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
            },
        );

        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(
                datos.mensaje || "No fue posible realizar la búsqueda.",
            );
        }

        if (!datos.alumnos || datos.alumnos.length === 0) {
            resultados.textContent =
                "No se encontraron alumnos con ese nombre.";
            return;
        }

        // LIMPIAR CONSULTA DE CALIFICACIONES
        document.addEventListener("click", function (event) {
            if (!event.target.closest("#btnLimpiarCalificaciones")) return;

            const input = document.getElementById("buscarAlumnoCalificaciones");
            const resultados = document.getElementById(
                "resultadosBusquedaCalificaciones",
            );
            const areaCalificaciones = document.getElementById(
                "areaResultadosCalificaciones",
            );
            const contenido = document.getElementById(
                "contenidoCalificacionesAlumno",
            );

            if (input) input.value = "";

            if (resultados) {
                resultados.innerHTML = "";
                resultados.style.display = "none";
            }

            if (areaCalificaciones) {
                areaCalificaciones.style.display = "none";
            }

            if (contenido) {
                contenido.innerHTML = "";
            }
        });

        // IMPRIMIR CALIFICACIONES DEL ALUMNO
        document.addEventListener("click", function (event) {
            if (!event.target.closest("#btnImprimirCalificaciones")) return;

            const areaCalificaciones = document.getElementById(
                "areaResultadosCalificaciones",
            );

            if (
                !areaCalificaciones ||
                areaCalificaciones.style.display === "none"
            ) {
                alert(
                    "Primero debes buscar un alumno para imprimir sus calificaciones.",
                );
                return;
            }

            window.print();
        });

        // Consultar automáticamente el primer alumno encontrado
        const alumnoEncontrado = datos.alumnos[0];

        resultados.style.display = "none";

        const respuestaAlumno = await fetch(
            `/admin/calificaciones/alumno/${encodeURIComponent(alumnoEncontrado.id)}`,
            {
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
            },
        );

        const datosAlumno = await respuestaAlumno.json();

        if (!respuestaAlumno.ok) {
            throw new Error(
                datosAlumno.mensaje ||
                    "No fue posible consultar las calificaciones.",
            );
        }

        const alumno = datosAlumno.alumno;
        areaCalificaciones.dataset.alumnoId = alumno.id;
        const contenido = document.getElementById(
            "contenidoCalificacionesAlumno",
        );

        if (!contenido) return;

        const nombreCompleto = [
            alumno.nombre,
            alumno.apellido_paterno,
            alumno.apellido_materno,
        ]
            .filter(Boolean)
            .join(" ");

        contenido.innerHTML = "";

        const encabezado = document.createElement("div");
        encabezado.className = "datos-alumno-calificaciones";

        const nombreElemento = document.createElement("h3");
        nombreElemento.textContent = "Alumno: " + nombreCompleto;

        const gradoElemento = document.createElement("p");
        gradoElemento.textContent = "Grado: " + alumno.grado;

        const grupoElemento = document.createElement("p");
        grupoElemento.textContent = "Grupo: " + alumno.grupo;

        encabezado.append(nombreElemento, gradoElemento, grupoElemento);
        contenido.appendChild(encabezado);

        const materias = [
            ["espanol", "Español"],
            ["matematicas", "Matemáticas"],
            ["ciencias", "Ciencias"],
            ["formacion_civica", "Formación cívica y ética"],
            ["historia", "Historia"],
            ["geografia", "Geografía"],
            ["ingles", "Inglés"],
            ["educacion_fisica", "Educación física"],
        ];

        const contenedorTabla = document.createElement("div");
        contenedorTabla.className = "contenedor-tabla-calificaciones";

        const tabla = document.createElement("table");
        tabla.className = "tabla-calificaciones";

        const encabezadoTabla = document.createElement("thead");
        const filaEncabezado = document.createElement("tr");

        const thMateria = document.createElement("th");
        thMateria.textContent = "Materia";
        filaEncabezado.appendChild(thMateria);

        for (let semestre = 1; semestre <= 6; semestre++) {
            const th = document.createElement("th");
            th.textContent = semestre + "° semestre";
            filaEncabezado.appendChild(th);
        }

        encabezadoTabla.appendChild(filaEncabezado);
        tabla.appendChild(encabezadoTabla);

        const cuerpoTabla = document.createElement("tbody");

        materias.forEach(([clave, etiqueta]) => {
            const fila = document.createElement("tr");

            const celdaMateria = document.createElement("td");
            celdaMateria.textContent = etiqueta;
            fila.appendChild(celdaMateria);

            for (let semestre = 1; semestre <= 6; semestre++) {
                const celda = document.createElement("td");
                const calificacion = alumno[`${clave}_sem${semestre}`];

                if (
                    calificacion !== null &&
                    calificacion !== undefined &&
                    calificacion !== ""
                ) {
                    celda.textContent = calificacion;

                    if (Number(calificacion) >= 6) {
                        celda.classList.add("calificacion-aprobada");
                    } else {
                        celda.classList.add("calificacion-reprobada");
                    }
                } else {
                    celda.textContent = "—";
                }

                fila.appendChild(celda);
            }

            cuerpoTabla.appendChild(fila);
        });

        tabla.appendChild(cuerpoTabla);
        contenedorTabla.appendChild(tabla);
        contenido.appendChild(contenedorTabla);

        if (alumno.promedio !== null && alumno.promedio !== undefined) {
            const promedio = document.createElement("p");
            promedio.textContent = "Promedio: " + alumno.promedio;
            promedio.style.fontWeight = "bold";
            promedio.style.marginTop = "15px";
            contenido.appendChild(promedio);
        }

        areaCalificaciones.style.display = "block";
    } catch (error) {
        resultados.style.display = "block";
        resultados.textContent = error.message;
        areaCalificaciones.style.display = "none";

        console.error("Error al consultar calificaciones:", error);
    }
});

// DESCARGAR PDF DE CALIFICACIONES DEL ALUMNO
document.addEventListener("click", function (event) {
    if (!event.target.closest("#btnPdfCalificaciones")) return;

    const areaCalificaciones = document.getElementById(
        "areaResultadosCalificaciones",
    );

    if (!areaCalificaciones || areaCalificaciones.style.display === "none") {
        alert(
            "Primero debes buscar un alumno para descargar sus calificaciones.",
        );
        return;
    }

    const alumnoId = areaCalificaciones.dataset.alumnoId;

    if (!alumnoId) {
        alert("No se encontró el alumno seleccionado.");
        return;
    }

    window.location.href = `/admin/calificaciones/alumno/${encodeURIComponent(alumnoId)}/pdf`;
});

// Registrar y actualizar profesores mediante AJAX
document.addEventListener(
    "submit",
    async function (e) {
        if (e.target.id !== "formProfesor") {
            return;
        }

        e.preventDefault();

        const formulario = e.target;
        const datos = new FormData(formulario);

        const botonGuardar = document.querySelector("#btnGuardarProfesor");
        botonGuardar.disabled = true;

        try {
            const respuesta = await fetch(formulario.action, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                },
                body: datos,
            });

            const resultado = await respuesta.json();

            if (!respuesta.ok) {
                alert(
                    resultado.message || "No se pudo guardar la información.",
                );
                botonGuardar.disabled = false;
                return;
            }

            const esEdicion =
                !document.querySelector("#metodoFormulario").disabled;

            const actualizacion = await fetch("/admin/profesores/contenido");
            const contenido = await actualizacion.text();

            document.querySelector("#contenidoSeccion").innerHTML = contenido;

            const modalExitoRegistro = document.querySelector(
                "#modalExitoRegistro",
            );

            if (modalExitoRegistro) {
                modalExitoRegistro.querySelector("h3").textContent = esEdicion
                    ? "¡Profesor actualizado!"
                    : "¡Profesor registrado!";

                modalExitoRegistro.querySelector("p").textContent = esEdicion
                    ? "El profesor se actualizó correctamente."
                    : "El profesor se registró correctamente.";

                modalExitoRegistro.style.display = "flex";
            }
        } catch (error) {
            console.error("Error al guardar profesor:", error);
            alert("Ocurrió un error al guardar la información.");
            botonGuardar.disabled = false;
        }
    },
    true,
);
// Eliminar profesores mediante ventana modal
let profesorIdPendiente = null;

document.addEventListener("click", async function (e) {
    const botonEliminar = e.target.closest(".btn-eliminar-profesor");
    const modal = document.querySelector("#modalEliminarProfesor");

    // Abrir modal
    if (botonEliminar) {
        profesorIdPendiente = botonEliminar.dataset.id;

        if (modal) {
            modal.style.display = "flex";
        }

        return;
    }

    // Editar profesor en el formulario principal
    if (e.target.closest(".btn-editar")) {
        const botonEditar = e.target.closest(".btn-editar");
        const form = document.querySelector("#formProfesor");

        if (!form) return;

        form.action = form.dataset.updateUrl + "/" + botonEditar.dataset.id;

        document.querySelector("#metodoFormulario").disabled = false;

        document.querySelector("#nombre_completo").value =
            botonEditar.dataset.nombre || "";

        document.querySelector("#correo_electronico").value =
            botonEditar.dataset.correo || "";

        document.querySelector("#telefono").value =
            botonEditar.dataset.telefono || "";

        document.querySelector("#materias").value =
            botonEditar.dataset.materias || "";

        document.querySelector("#btnGuardarProfesor").textContent =
            "Actualizar profesor";

        document.querySelector("#btnCancelarEdicion").style.display =
            "inline-block";

        form.scrollIntoView({
            behavior: "smooth",
            block: "start",
        });

        return;
    }

    // Cancelar edición
    if (e.target.closest("#btnCancelarEdicion")) {
        const form = document.querySelector("#formProfesor");

        form.reset();

        form.action = form.dataset.storeUrl;

        document.querySelector("#metodoFormulario").disabled = true;

        document.querySelector("#btnGuardarProfesor").textContent =
            "Registrar profesor";

        document.querySelector("#btnCancelarEdicion").style.display = "none";

        return;
    }
    // Cancelar eliminación
    if (e.target.closest("#cancelarEliminar")) {
        profesorIdPendiente = null;

        if (modal) {
            modal.style.display = "none";
        }

        return;
    }

    // Cerrar ventana de éxito
    if (e.target.closest("#cerrarModalExito")) {
        const modalExito = document.querySelector("#modalExitoEliminar");

        if (modalExito) {
            modalExito.style.display = "none";
        }

        return;
    }

    // Cerrar ventana de éxito al registrar profesor
    if (e.target.closest("#cerrarModalExitoRegistro")) {
        const modalExitoRegistro = document.querySelector(
            "#modalExitoRegistro",
        );

        if (modalExitoRegistro) {
            modalExitoRegistro.style.display = "none";
        }

        return;
    }

    // Confirmar eliminación
    if (e.target.closest("#confirmarEliminar")) {
        if (!profesorIdPendiente) return;

        const id = profesorIdPendiente;

        const token = document.querySelector(
            '#formProfesor input[name="_token"]',
        )?.value;

        const botonConfirmar = e.target.closest("#confirmarEliminar");

        botonConfirmar.disabled = true;

        try {
            const respuesta = await fetch(`/admin/profesores/${id}`, {
                method: "DELETE",
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": token,
                },
            });

            const resultado = await respuesta.json();

            if (!respuesta.ok) {
                alert(resultado.message || "No se pudo eliminar el profesor.");
                botonConfirmar.disabled = false;
                return;
            }

            profesorIdPendiente = null;

            const actualizacion = await fetch("/admin/profesores/contenido");
            const contenido = await actualizacion.text();

            document.querySelector("#contenidoSeccion").innerHTML = contenido;

            // Mostrar ventana modal de éxito
            const modalExito = document.querySelector("#modalExitoEliminar");

            if (modalExito) {
                modalExito.style.display = "flex";
            }
        } catch (error) {
            console.error("Error al eliminar profesor:", error);
            alert("Ocurrió un error al eliminar al profesor.");

            botonConfirmar.disabled = false;
        }

        return;
    }

    // Cerrar modal al pulsar fuera de la ventana
    if (e.target === modal) {
        profesorIdPendiente = null;
        modal.style.display = "none";
    }
});

// ABRIR MÓDULO LISTA DE ALUMNOS
document.addEventListener("click", async function (e) {

    const boton = e.target.closest("#btnListaAlumnos");

    if (!boton) return;

    const espacio = document.querySelector("#espacioListaAlumnos");

    if (!espacio) return;

    boton.disabled = true;
    boton.textContent = "Cargando...";

    try {
        const respuesta = await fetch("/admin/alumnos/lista/contenido");

        if (!respuesta.ok) {
            throw new Error("No se pudo cargar la lista de alumnos.");
        }

        const contenido = await respuesta.text();

        espacio.innerHTML = contenido;

    } catch (error) {
        console.error("Error al cargar lista de alumnos:", error);
        espacio.innerHTML = "<p>No se pudo cargar la lista de alumnos.</p>";

    } finally {
        boton.disabled = false;
        boton.innerHTML = '<ion-icon name="list-outline"></ion-icon> Lista de alumnos';
    }
});

// BUSCAR ALUMNOS EN LA LISTA
document.addEventListener("click", async function (e) {

    const boton = e.target.closest("#btnBuscarListaAlumnos");

    if (!boton) return;

    const grado = document.querySelector("#gradoListaAlumnos")?.value || "";
    const grupo = document.querySelector("#grupoListaAlumnos")?.value || "";
    const resultados = document.querySelector("#resultadosListaAlumnos");

    if (!resultados) return;

    const parametros = new URLSearchParams({
        grado: grado,
        grupo: grupo
    });

    boton.disabled = true;
    resultados.style.display = "block";
    resultados.innerHTML = "<p>Buscando alumnos...</p>";

    try {
        const respuesta = await fetch(
            `/admin/alumnos/lista/buscar?${parametros.toString()}`
        );

        if (!respuesta.ok) {
            throw new Error("No se pudo realizar la búsqueda.");
        }

        resultados.innerHTML = await respuesta.text();

    } catch (error) {
        console.error("Error al buscar alumnos:", error);
        resultados.innerHTML = "<p>Ocurrió un error al buscar los alumnos.</p>";

    } finally {
        boton.disabled = false;
    }
});


// LIMPIAR BÚSQUEDA DE ALUMNOS
document.addEventListener("click", function (e) {

    const boton = e.target.closest("#btnLimpiarListaAlumnos");

    if (!boton) return;

    const grado = document.querySelector("#gradoListaAlumnos");
    const grupo = document.querySelector("#grupoListaAlumnos");
    const resultados = document.querySelector("#resultadosListaAlumnos");

    if (grado) grado.value = "";
    if (grupo) grupo.value = "";

    if (resultados) {
        resultados.innerHTML = "";
        resultados.style.display = "none";
    }
});

// DESCARGAR PDF DE LA LISTA DE ALUMNOS
document.addEventListener("click", function (e) {

    const boton = e.target.closest("#btnPdfListaAlumnos");

    if (!boton) return;

    const grado = document.querySelector("#gradoListaAlumnos")?.value || "";
    const grupo = document.querySelector("#grupoListaAlumnos")?.value || "";

    const parametros = new URLSearchParams({
        grado: grado,
        grupo: grupo
    });

    window.location.href =
        `/admin/alumnos/lista/pdf?${parametros.toString()}`;
});

// IMPRIMIR LISTA DE ALUMNOS
document.addEventListener("click", function (e) {

    const boton = e.target.closest("#btnImprimirListaAlumnos");

    if (!boton) return;

    const area = document.querySelector("#areaImpresionListaAlumnos");

    if (!area) return;

    window.print();
});