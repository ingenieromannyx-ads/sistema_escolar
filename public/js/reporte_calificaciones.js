document.addEventListener("DOMContentLoaded", function () {

    // =====================================
    // COLOREAR CALIFICACIONES
    // =====================================

    const calificaciones = document.querySelectorAll(
        ".calificacion, .promedio, #promedioGeneral"
    );

    calificaciones.forEach(function (celda) {

        const texto = celda.textContent.trim();

        // Ignorar celdas vacías
        if (texto === "") return;

        const nota = Number(texto);

        if (!Number.isFinite(nota)) return;

        celda.classList.remove("reprobatoria", "aprobatoria");

        // De 0 a 5: reprobatoria
        if (nota >= 0 && nota <= 5) {
            celda.classList.add("reprobatoria");
        }

        // De 6 a 10: aprobatoria
        else if (nota >= 6 && nota <= 10) {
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

});
