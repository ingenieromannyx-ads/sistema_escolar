<div class="modulo-profesores">

    <h2>Registro de profesores</h2>

    <p>Administra la información del personal docente.</p>

    <section class="formulario-profesores">

    <h3>Datos del profesor</h3>

    <form
        id="formProfesor"
        action="{{ route('admin.profesores.store') }}"
        data-update-url="{{ url('/admin/profesores') }}"
        data-store-url="{{ route('admin.profesores.store') }}"
        method="POST"
    >

        @csrf

        <input
            type="hidden"
            name="_method"
            id="metodoFormulario"
            value="PUT"
            disabled
        >

        <div class="campo-profesor campo-nombre">
            <label for="nombre_completo">Nombre completo</label>
            <input
                type="text"
                id="nombre_completo"
                name="nombre_completo"
                placeholder="Escribe el nombre completo del profesor"
                required
            >
        </div>

        <div class="campo-profesor">
            <label for="correo_electronico">Correo electrónico</label>
            <input
                type="email"
                id="correo_electronico"
                name="correo_electronico"
                placeholder="ejemplo@correo.com"
            >
        </div>

        <div class="campo-profesor">
            <label for="telefono">Número de teléfono</label>
            <input
                type="text"
                id="telefono"
                name="telefono"
                placeholder="Número de teléfono"
            >
        </div>

        <div class="campo-profesor campo-materias">
            <label for="materias">Materias que imparte</label>
            <textarea
                id="materias"
                name="materias"
                placeholder="Escribe manualmente una o varias materias que imparte el profesor."
            ></textarea>

            <small>
                Campo de texto libre. Puedes escribir una o varias materias.
            </small>
        </div>

        <div class="botones-profesores">

            <button type="submit" id="btnGuardarProfesor">
                Registrar profesor
            </button>

            <button type="reset" class="btn-limpiar">
                Limpiar formulario
            </button>

            <button
                type="button"
                id="btnCancelarEdicion"
                style="display: none;"
            >
                Cancelar
            </button>

        </div>

    </form>

</section>

    <section class="tabla-profesores">

        <h3>Profesores registrados</h3>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre completo</th>
                    <th>Correo electrónico</th>
                    <th>Teléfono</th>
                    <th>Materias</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($profesores as $profesor)

                    <tr>
                        <td>{{ $profesor->id }}</td>
                        <td>{{ $profesor->nombre_completo }}</td>
                        <td>{{ $profesor->correo_electronico }}</td>
                        <td>{{ $profesor->telefono }}</td>
                        <td>{{ $profesor->materias }}</td>
                        <td>
    <div class="acciones-profesor">

       <button
    type="button"
    class="btn-editar"
    data-id="{{ $profesor->id }}"
    data-nombre="{{ $profesor->nombre_completo }}"
    data-correo="{{ $profesor->correo_electronico }}"
    data-telefono="{{ $profesor->telefono }}"
    data-materias="{{ $profesor->materias }}"
>
    Editar
</button>
        <button type="button"
            class="btn-eliminar-profesor"
            data-id="{{ $profesor->id }}">
            Eliminar
        </button>

    </div>
</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            Todavía no hay profesores registrados.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </section>

  
    <!-- Modal de confirmación para eliminar profesor -->
<div id="modalEliminarProfesor" class="modal-eliminar-profesor">

    <div class="contenido-modal-eliminar">

        <h3>¿Eliminar profesor?</h3>

        <p>
            ¿Estás seguro de que deseas eliminar este registro?
            Esta acción no se puede deshacer.
        </p>

        <div class="botones-modal-eliminar">
            <button type="button" id="cancelarEliminar">
                Cancelar
            </button>

            <button type="button" id="confirmarEliminar">
                Sí, eliminar
            </button>
        </div>

    </div>

</div>

<!-- Modal de éxito al eliminar profesor -->
<div id="modalExitoEliminar" class="modal-eliminar-profesor">
    <div class="contenido-modal-eliminar modal-exito-contenido">

        <div class="icono-exito-eliminar">
            <i class="fas fa-check-circle"></i>
        </div>

        <h3>¡Profesor eliminado!</h3>

        <p>El profesor se eliminó correctamente.</p>

        <div class="botones-modal-eliminar">
            <button type="button" id="cerrarModalExito">
                Aceptar
            </button>
        </div>

    </div>
</div>

<!-- Modal de éxito al registrar profesor -->
<div id="modalExitoRegistro" class="modal-eliminar-profesor">
    <div class="contenido-modal-eliminar modal-exito-contenido">

        <div class="icono-exito-eliminar">
            <i class="fas fa-check-circle"></i>
        </div>

        <h3>¡Profesor registrado!</h3>

        <p>El profesor se registró correctamente.</p>

        <div class="botones-modal-eliminar">
            <button type="button" id="cerrarModalExitoRegistro">
                Aceptar
            </button>
        </div>

    </div>
</div>

