<style>
    .resultados-lista-alumnos {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0,0,0,.07);
        color: #123b65;
    }

    .encabezado-resultados-lista {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .encabezado-resultados-lista h3 {
        margin: 0 0 8px;
        font-size: 20px;
    }

    .acciones-resultados-lista {
        display: flex;
        gap: 8px;
    }

    .acciones-resultados-lista button {
        border: none;
        border-radius: 6px;
        padding: 9px 14px;
        color: white;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-pdf-lista {
        background: #b42318;
    }

    .btn-imprimir-lista {
        background: #147d46;
    }

    .datos-impresion-lista {
        display: flex;
        gap: 35px;
        margin-bottom: 15px;
        font-size: 14px;
        color: #111;
    }

    .tabla-lista-alumnos {
        width: 100%;
        border-collapse: collapse;
        color: #111;
    }

    .tabla-lista-alumnos th,
    .tabla-lista-alumnos td {
        border: 1px solid #555;
        padding: 10px;
        text-align: left;
    }

    .tabla-lista-alumnos th {
        background: #123b65;
        color: white;
        font-size: 13px;
    }

    .tabla-lista-alumnos th:first-child,
.tabla-lista-alumnos td:first-child {
    width: 10%;
    text-align: center;
}

.tabla-lista-alumnos th:nth-child(2),
.tabla-lista-alumnos td:nth-child(2) {
    width: 35%;
}

.tabla-lista-alumnos th:last-child,
.tabla-lista-alumnos td:last-child {
    width: 55%;
}

    .tabla-lista-alumnos tbody tr {
        height: 42px;
    }

    @media print {
        @page {
            size: landscape;
            margin: 12mm;
        }

        body * {
            visibility: hidden !important;
        }

        #areaImpresionListaAlumnos,
        #areaImpresionListaAlumnos * {
            visibility: visible !important;
        }

        #areaImpresionListaAlumnos {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .acciones-resultados-lista {
            display: none !important;
        }

        .tabla-lista-alumnos th {
            background: #ddd !important;
            color: #111 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<section class="resultados-lista-alumnos">

    <div class="encabezado-resultados-lista">
        <div>
            <h3>Lista de alumnos</h3>
        </div>

        <div class="acciones-resultados-lista">
            <button type="button" id="btnPdfListaAlumnos" class="btn-pdf-lista">
                PDF
            </button>

            <button type="button" id="btnImprimirListaAlumnos" class="btn-imprimir-lista">
                Imprimir
            </button>
        </div>
    </div>

    <div id="areaImpresionListaAlumnos">

        <div class="datos-impresion-lista">
            <strong>GRADO: {{ $gradoSeleccionado }}</strong>
            <strong>GRUPO: {{ $grupoSeleccionado }}</strong>
        </div>

        <table class="tabla-lista-alumnos">
            <thead>
                <tr>
    <th>N.º DE LISTA</th>
    <th>NOMBRE DEL ALUMN@</th>
    <th>OBSERVACIONES</th>
</tr>
            </thead>

            <tbody>
               @forelse($alumnos as $indice => $alumno)
    <tr>
        <td>{{ $indice + 1 }}</td>

        <td>
            {{ trim($alumno->apellido_paterno . ' ' . ($alumno->apellido_materno ?? '') . ' ' . $alumno->nombre) }}
        </td>

        <td></td>
    </tr>
                @empty
                    <tr>
                        <td colspan="3">No se encontraron alumnos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</section>