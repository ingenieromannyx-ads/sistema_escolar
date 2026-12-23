<div class="modulo-profesores">

    <h2>Registro de profesores</h2>

    <p>Administra la información del personal docente.</p>

    <section class="formulario-profesores">

        <h3>Datos del profesor</h3>

        <form id="formRegistroProfesor">

            @csrf

            <label for="nombre_completo">Nombre completo</label>
            <input type="text" id="nombre_completo" name="nombre_completo" required>

            <label for="correo_electronico">Correo electrónico</label>
            <input type="email" id="correo_electronico" name="correo_electronico">

            <label for="telefono">Número de teléfono</label>
            <input type="text" id="telefono" name="telefono">

            <label for="materias">Materias que imparte</label>
            <textarea id="materias" name="materias"></textarea>

            <label>Asignar grado y grupo</label>

            <div class="asignaciones-profesores">
                @foreach ([
                    '1-A' => '1° A',
                    '1-B' => '1° B',
                    '2-A' => '2° A',
                    '2-B' => '2° B',
                    '3-A' => '3° A',
                    '3-B' => '3° B'
                ] as $valor => $texto)

                    <label>
                        <input
                            type="checkbox"
                            name="asignaciones[]"
                            value="{{ $valor }}"
                        >
                        {{ $texto }}
                    </label>

                @endforeach
            </div>

            <button type="submit">Registrar profesor</button>
            <button type="reset">Limpiar formulario</button>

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
                    <th>Grado y grupo asignado(s)</th>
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
                            {{ implode(', ', array_map(
                                fn($asignacion) => str_replace(
                                    ['1-A', '1-B', '2-A', '2-B', '3-A', '3-B'],
                                    ['1° A', '1° B', '2° A', '2° B', '3° A', '3° B'],
                                    $asignacion
                                ),
                                $profesor->asignaciones ?? []
                            )) }}
                        </td>
                        <td>
                            Pendiente
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Todavía no hay profesores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </section>

</div>