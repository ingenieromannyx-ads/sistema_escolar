    <style>

        .modulo-importacion {
            width: 100%;
            padding: 30px;
            color: #123b65;
        }

        .encabezado-importacion {
            margin-bottom: 25px;
        }

        .encabezado-importacion h2 {
            font-size: 26px;
            margin-bottom: 10px;
            color: #fff;
        }

        .encabezado-importacion p {
            color: #666;
            font-size: 15px;
        }

        .tarjeta-importacion {
            max-width: 700px;
            margin: 15px auto;
            padding: 22px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
            text-align: center;
        }

        .icono-excel {
            font-size: 65px;
            color: #16834a;
            margin-bottom: 1px;
        }

        .tarjeta-importacion h3 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .descripcion-importacion {
            color: #666;
            margin-bottom: 15px;
        }

        .etiqueta-archivo {
            display: block;
            text-align: left;
            margin-bottom: 10px;
            font-weight: bold;
        }

        #archivoExcel {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccd5df;
            border-radius: 8px;
            margin-bottom: 22px;
            background: #f8fafc;
        }

        .btn-importar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px;
            background: #147d46;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: .3s;
        }

        .btn-importar:hover {
            background: #0d6135;
        }

        .nota-importacion {
            display: flex;
            gap: 10px;
            text-align: left;
            padding: 15px;
            margin-top: 25px;
            background: #edf5ff;
            border-radius: 8px;
            color: #315779;
            font-size: 14px;
        }

        .nota-importacion ion-icon {
            font-size: 22px;
            flex-shrink: 0;
        }

        @media (max-width: 600px) {
            .modulo-importacion {
                padding: 15px;
            }

            .tarjeta-importacion {
                padding: 22px;
            }
        }

        /* MODAL DE IMPORTACIÓN */
.modal-importacion {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(0, 0, 0, 0.55);
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal-importacion.modal-visible {
    display: flex;
}

.contenido-modal-importacion {
    width: 100%;
    max-width: 420px;
    padding: 35px 25px;
    background: #fff;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}

.icono-modal-importacion {
    font-size: 65px;
    color: #16834a;
    margin-bottom: 15px;
}

.icono-modal-importacion.modal-error {
    color: #c62828;
}

.contenido-modal-importacion h2 {
    font-size: 23px;
    margin-bottom: 12px;
    color: #123b65;
}

.contenido-modal-importacion p {
    font-size: 15px;
    color: #555;
    margin-bottom: 25px;
}

#cerrarModalImportacion {
    padding: 12px 35px;
    background: #147d46;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
}

#cerrarModalImportacion:hover {
    background: #0d6135;
}
    </style>


    <main class="modulo-importacion">

        <div class="encabezado-importacion">
            <h2>Importar calificaciones desde Excel</h2>

            <p>
                Carga las calificaciones de los alumnos correspondientes
                al semestre que deseas registrar.
            </p>
        </div>

        <section class="tarjeta-importacion">

            <div class="icono-excel">
                <ion-icon name="document-text-outline"></ion-icon>
            </div>

            <h3>Seleccionar archivo Excel</h3>

            <p class="descripcion-importacion">
                El sistema identificará automáticamente el semestre
                mediante los encabezados del archivo.
            </p>

           <form
                 id="formImportacion"
                 action="{{ route('admin.calificaciones.importar') }}"
                 method="POST"
                 enctype="multipart/form-data"
                 >
                @csrf

                <label for="archivoExcel" class="etiqueta-archivo">
                    Selecciona tu archivo:
                </label>

                <input
                    type="file"
                    name="archivo"
                    id="archivoExcel"
                    accept=".xlsx,.xls,.csv"
                    required
                >

                <button type="submit" class="btn-importar">
                    <ion-icon name="cloud-upload-outline"></ion-icon>
                    Importar calificaciones
                </button>

            </form>

            <div class="nota-importacion">
                <ion-icon name="information-circle-outline"></ion-icon>

                <span>
                    Importa un archivo por semestre. Los datos de los
                    demás semestres se conservarán durante la actualización.
                </span>
            </div>

        </section>

    </main>

    <!-- MODAL DE RESULTADO DE IMPORTACIÓN -->
<div id="modalImportacion" class="modal-importacion">

    <div class="contenido-modal-importacion">

        <div id="iconoModalImportacion" class="icono-modal-importacion">
            <ion-icon name="checkmark-circle-outline"></ion-icon>
        </div>

        <h2 id="tituloModalImportacion">Importación correcta</h2>

        <p id="mensajeModalImportacion">
            El archivo se importó correctamente.
        </p>

        <button type="button" id="cerrarModalImportacion">
            Aceptar
        </button>

    </div>

</div>

