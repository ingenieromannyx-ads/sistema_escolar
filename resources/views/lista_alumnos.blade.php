<style>
    .modulo-lista-alumnos {
        width: 100%;
        padding: 20px;
        color: #123b65;
    }

    .encabezado-lista-alumnos {
        margin-bottom: 20px;
    }

    .encabezado-lista-alumnos h2 {
        color: #fff;
        font-size: 24px;
        margin-bottom: 6px;
    }

    .encabezado-lista-alumnos p {
        color: #777;
        font-size: 14px;
    }

    .filtros-lista-alumnos {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 12px;
        padding: 18px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0,0,0,.07);
    }

    .campo-lista-alumnos {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .campo-lista-alumnos label {
        font-size: 13px;
        font-weight: 600;
    }

    .campo-lista-alumnos select {
        width: 145px;
        padding: 9px;
        border: 1px solid #ccd5df;
        border-radius: 6px;
        font-size: 14px;
    }

    .boton-lista-alumnos {
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-buscar-lista {
        background: #147d46;
    }

    .btn-limpiar-lista {
        background: #64748b;
    }

    #resultadosListaAlumnos {
        margin-top: 20px;
    }

    @media(max-width: 600px) {
        .filtros-lista-alumnos {
            align-items: stretch;
        }

        .campo-lista-alumnos,
        .campo-lista-alumnos select {
            width: 100%;
        }
    }
</style>

<main class="modulo-lista-alumnos">

    <section class="filtros-lista-alumnos">

        <div class="campo-lista-alumnos">
            <label for="gradoListaAlumnos">Grado</label>

            <select id="gradoListaAlumnos">
                <option value="">Todos los grados</option>

                @foreach($grados as $grado)
                    <option value="{{ $grado }}">
                        {{ $grado }}°
                    </option>
                @endforeach
            </select>
        </div>

        <div class="campo-lista-alumnos">
            <label for="grupoListaAlumnos">Grupo</label>

            <select id="grupoListaAlumnos">
                <option value="">Todos los grupos</option>

                @foreach($grupos as $grupo)
                    <option value="{{ $grupo }}">
                        {{ $grupo }}
                    </option>
                @endforeach
            </select>
        </div>

        <button
            type="button"
            id="btnBuscarListaAlumnos"
            class="boton-lista-alumnos btn-buscar-lista">
            <ion-icon name="search-outline"></ion-icon>
            Buscar
        </button>

        <button
            type="button"
            id="btnLimpiarListaAlumnos"
            class="boton-lista-alumnos btn-limpiar-lista">
            <ion-icon name="refresh-outline"></ion-icon>
            Limpiar
        </button>

    </section>

    <section id="resultadosListaAlumnos" style="display:none;">
    </section>

</main>