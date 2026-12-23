
<div class="modulo-profesores">

    <h2>Registro de profesores</h2>

    <p>Administra la información del personal docente.</p>

    <section class="formulario-profesores">

        <h3>Datos del profesor</h3>

        <form id="formRegistroProfesor">

            @csrf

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
                <button type="submit">Registrar profesor</button>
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

        <button type="button"
            class="btn-editar-profesor"
            data-id="{{ $profesor->id }}">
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

<!-- Modal para editar profesor -->
<div id="modalEditarProfesor" class="modal-eliminar-profesor">

    <div class="contenido-modal-eliminar modal-editar-contenido">

        <h3>Editar información del profesor</h3>

        <form id="formEditarProfesor">

            @csrf

            <input type="hidden" id="editar_profesor_id" name="id">

            <div class="campo-editar-profesor">
                <label for="editar_nombre_completo">Nombre completo</label>
                <input type="text"
                    id="editar_nombre_completo"
                    name="nombre_completo"
                    required>
            </div>

            <div class="campo-editar-profesor">
                <label for="editar_correo_electronico">Correo electrónico</label>
                <input type="email"
                    id="editar_correo_electronico"
                    name="correo_electronico">
            </div>

            <div class="campo-editar-profesor">
                <label for="editar_telefono">Número de teléfono</label>
                <input type="text"
                    id="editar_telefono"
                    name="telefono">
            </div>

            <div class="campo-editar-profesor">
                <label for="editar_materias">Materias que imparte</label>
                <textarea id="editar_materias"
                    name="materias"></textarea>
            </div>

            <div class="botones-modal-eliminar">

                <button type="button" id="cancelarEdicionProfesor">
                    Cancelar
                </button>

                <button type="submit" id="guardarEdicionProfesor">
                    Guardar cambios
                </button>

            </div>

        </form>

    </div>

</div>

</div>


<!-- Modal de éxito al editar profesor -->
<div id="modalExitoEdicion" class="modal-exito-eliminar">

    <div class="contenido-modal-exito-eliminar">

        <div class="icono-exito-eliminar">
            ✓
        </div>

        <h3>¡Cambios guardados!</h3>

        <p>
            La información del profesor se actualizó correctamente.
        </p>

        <button type="button" id="cerrarModalExitoEdicion">
            Aceptar
        </button>

    </div>

</div>