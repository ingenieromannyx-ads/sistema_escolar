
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
                        <td>Pendiente</td>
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

</div>
