<x-layouts::app title="Registro de asistencia">
    <form method="GET" action="{{ route('coordinador.asistencias.index') }}" class="mb-6 flex flex-wrap items-end gap-4">
        <div>
            <label for="buscar_convocatoria" class="etiqueta">Actividad realizada</label>
            <select id="buscar_convocatoria" name="convocatoria_id" class="campo">
                <option value="">-- Seleccione --</option>
                @foreach ($convocatorias as $conv)
                    <option value="{{ $conv->id }}" @selected(request('convocatoria_id') == $conv->id)>
                        {{ $conv->actividad }} ({{ $conv->fecha_actividad->format('d/m/Y') }}) - {{ ucfirst($conv->estado) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn">Ver voluntarios</button>
    </form>

    @error('convocatoria_id') <p class="error mb-4">{{ $message }}</p> @enderror

    @if ($convocatorias->count() == 0)
        <p class="text-sm">Tu organización aún no tiene actividades realizadas.</p>
    @endif

    @if ($convocatoria)
        <form method="POST" action="{{ route('coordinador.asistencias.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="convocatoria_id" value="{{ $convocatoria->id }}">

            <p class="text-sm">
                <strong>{{ $convocatoria->actividad }}</strong> -
                {{ $convocatoria->fecha_actividad->format('d/m/Y H:i') }} -
                {{ $convocatoria->ubicacion }}
            </p>

            <div class="max-w-xs">
                <label for="horas" class="etiqueta">Horas de voluntariado</label>
                <input type="number" id="horas" name="horas" value="{{ old('horas', $horas) }}" min="1" max="24" class="campo">
                @error('horas') <p class="error">{{ $message }}</p> @enderror
            </div>

            <table class="tabla">
                <tr>
                    <th>Asistió</th>
                    <th>Voluntario</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Registro</th>
                </tr>
                @forelse ($postulaciones as $post)
                    <tr>
                        <td><input type="checkbox" name="asistentes[]" value="{{ $post->id }}" @checked(in_array($post->id, old('asistentes', $marcados)))></td>
                        <td>{{ $post->voluntario->user->name }}</td>
                        <td>{{ $post->voluntario->user->email }}</td>
                        <td>{{ $post->voluntario->telefono }}</td>
                        <td>
                            @if ($post->asistencia)
                                {{ $post->asistencia->asistio ? 'Asistió ('.$post->asistencia->horas.' h)' : 'Faltó' }}
                            @else
                                Sin registrar
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Esta actividad no tiene voluntarios aprobados.</td>
                    </tr>
                @endforelse
            </table>

            @if (count($postulaciones) > 0)
                <button type="submit" class="btn">Guardar asistencia</button>
            @endif
        </form>
    @endif
</x-layouts::app>