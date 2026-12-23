<style>
    .modulo-calificaciones {
        width: 100%;
        padding: 25px;
        color: #123b65;
    }

    .encabezado-calificaciones {
        margin-bottom: 25px;
    }

    .encabezado-calificaciones h2 {
        font-size: 26px;
        color: #fff;
        margin-bottom: 8px;
    }

    .encabezado-calificaciones p {
        color: #666;
        font-size: 15px;
    }

    .tarjeta-busqueda-calificaciones {
        max-width: 850px;
        margin: 20px auto;
        padding: 25px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,.08);
    }

    .tarjeta-busqueda-calificaciones label {
        display: block;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .tarjeta-busqueda-calificaciones input {
        width: 100%;
        padding: 13px;
        border: 1px solid #ccd5df;
        border-radius: 8px;
        font-size: 15px;
        box-sizing: border-box;
    }

    .botones-calificaciones {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .botones-calificaciones button {
        flex: 1;
        min-width: 130px;
        padding: 12px;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 15px;
        cursor: pointer;
    }

    .btn-buscar-calificaciones {
        background: #147d46;
    }

    .btn-limpiar-calificaciones {
        background: #64748b;
    }

    .btn-pdf-calificaciones {
        background: #c62828;
    }

    .btn-imprimir-calificaciones {
        background: #123b65;
    }

    .resultados-busqueda-calificaciones {
        max-width: 850px;
        margin: 20px auto;
    }

    .alumno-encontrado {
        background: #fff;
        padding: 16px;
        margin-bottom: 10px;
        border-radius: 10px;
        border: 1px solid #dce5ee;
        cursor: pointer;
    }

    .alumno-encontrado:hover {
        background: #edf5ff;
    }

    .datos-alumno-calificaciones {
        background: #edf5ff;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .tabla-calificaciones {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        margin-top: 15px;
    }

    .tabla-calificaciones th,
    .tabla-calificaciones td {
        padding: 12px;
        border: 1px solid #dce5ee;
        text-align: center;
    }

    .tabla-calificaciones th {
        background: #123b65;
        color: #fff;
    }

    /* COLORES DE CALIFICACIONES */
.calificacion-aprobada {
    background-color: #d1fae5;
    color: #166534;
    font-weight: bold;
}

.calificacion-reprobada {
    background-color: #fee2e2;
    color: #b91c1c;
    font-weight: bold;
}

    .contenedor-tabla-calificaciones {
        overflow-x: auto;
    }

    #areaResultadosCalificaciones {
        max-width: 1100px;
        margin: 25px auto;
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,.08);
    }

    @media print {
        body * {
            visibility: hidden;
        }

        #areaResultadosCalificaciones,
        #areaResultadosCalificaciones * {
            visibility: visible;
        }

        #areaResultadosCalificaciones {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none;
        }
    }

    @media (max-width: 600px) {
        .modulo-calificaciones {
            padding: 15px;
        }

        .tarjeta-busqueda-calificaciones {
            padding: 18px;
        }
    }
</style>

<main class="modulo-calificaciones">

    <div class="encabezado-calificaciones">
        <h2>Consulta de calificaciones</h2>
        <p>Busca y consulta el historial académico individual de cada alumno.</p>
    </div>

    <section class="tarjeta-busqueda-calificaciones">

        <label for="buscarAlumnoCalificaciones">
            Nombre completo del alumno:
        </label>

        <input
            type="text"
            id="buscarAlumnoCalificaciones"
            placeholder="Escribe el nombre del alumno..."
        >

        <div class="botones-calificaciones">

            <button
                type="button"
                class="btn-buscar-calificaciones"
                id="btnBuscarAlumnoCalificaciones">
                <ion-icon name="search-outline"></ion-icon>
                Buscar alumno
            </button>

            <button
                type="button"
                class="btn-limpiar-calificaciones"
                id="btnLimpiarCalificaciones">
                <ion-icon name="refresh-outline"></ion-icon>
                Limpiar
            </button>

            <button
                type="button"
                class="btn-pdf-calificaciones"
                id="btnPdfCalificaciones">
                <ion-icon name="document-outline"></ion-icon>
                PDF
            </button>

            <button
                type="button"
                class="btn-imprimir-calificaciones"
                id="btnImprimirCalificaciones">
                <ion-icon name="print-outline"></ion-icon>
                Imprimir
            </button>

        </div>

    </section>

    <section
        id="resultadosBusquedaCalificaciones"
        class="resultados-busqueda-calificaciones"
        style="display:none;">
    </section>

    <section
        id="areaResultadosCalificaciones"
        style="display:none;">

        <div id="contenidoCalificacionesAlumno"></div>

    </section>

</main>