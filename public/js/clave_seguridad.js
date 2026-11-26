document.addEventListener("DOMContentLoaded", function () {

    // =====================================
    // COLOREAR CALIFICACIONES Y PROMEDIOS
    // =====================================

    const celdas = document.querySelectorAll(
        ".calificacion, .promedio, #promedioGeneral"
    );

    celdas.forEach(function (celda) {

        const texto = celda.textContent.trim();

        if (texto === "") {
            return;
        }

        const nota = Number(texto);

        if (!Number.isFinite(nota)) {
            return;
        }

        celda.classList.remove("reprobatoria", "aprobatoria");

        if (nota <= 5) {
            celda.classList.add("reprobatoria");
        } else if (nota >= 6) {
            celda.classList.add("aprobatoria");
        }

    });


    // =====================================
    // DESCARGAR REPORTE EN PDF
    // =====================================

    const botonPDF = document.getElementById("descargarPDF");

    if (botonPDF) {

        botonPDF.addEventListener("click", function () {

            const reporte = document.getElementById("reporteCalificaciones");

            if (!reporte) {
                alert("No se encontró el reporte de calificaciones.");
                return;
            }

            if (typeof html2pdf === "undefined") {
                alert("No se pudo cargar el generador de PDF. Revisa tu conexión a Internet.");
                return;
            }

            const opciones = {
                margin: 8,
                filename: "reporte_calificaciones.pdf",

                image: {
                    type: "jpeg",
                    quality: 0.98
                },

                html2canvas: {
                    scale: 2,
                    useCORS: true
                },

                jsPDF: {
                    unit: "mm",
                    format: "a4",
                    orientation: "landscape"
                }
            };

            html2pdf()
                .set(opciones)
                .from(reporte)
                .save();

        });

    }

        // =====================================
    // MODAL DE CLAVE DE SEGURIDAD INCORRECTA
    // =====================================

    const modalError = document.getElementById("modalError");
    const cerrarModal = document.getElementById("cerrarModal");

    if (modalError && cerrarModal) {

        cerrarModal.addEventListener("click", function () {
            modalError.remove();
        });

        modalError.addEventListener("click", function (evento) {
            if (evento.target === modalError) {
                modalError.remove();
            }
        });

    }

});
