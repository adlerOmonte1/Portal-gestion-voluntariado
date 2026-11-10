<x-layouts::app title="Convocatorias disponibles">
    <form method="GET" action="{{ route('voluntario.convocatorias.index') }}" class="mb-6 flex flex-wrap items-end gap-4">
        <div>
            <label for="organizacion_id" class="etiqueta">Organización</label>
            <select id="organizacion_id" name="organizacion_id" class="campo">
                <option value="">Todas</option>
                @foreach ($organizaciones as $org)
                    <option value="{{ $org->id }}" @selected(request('organizacion_id') == $org->id)>{{ $org->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="ubicacion" class="etiqueta">Ubicación</label>
            <input type="text" id="ubicacion" name="ubicacion" value="{{ request('ubicacion') }}" class="campo">
        </div>

        <button type="submit" class="btn">Filtrar</button>
        <a href="{{ route('voluntario.convocatorias.index') }}" class="enlace">Limpiar</a>
    </form>

    @error('convocatoria_id') <p class="error mb-4">{{ $message }}</p> @enderror

    <table class="tabla">
        <tr>
            <th>Actividad</th>
            <th>Organización</th>
            <th>Fecha</th>
            <th>Ubicación</th>
            <th>Habilidades</th>
            <th>Cupos</th>
            <th>Postula hasta</th>
            <th>Acción</th>
        </tr>
        @forelse ($convocatorias as $conv)
            <tr>
                <td>{{ $conv->actividad }}</td>
                <td>{{ $conv->organizacion->nombre }}</td>
                <td>{{ $conv->fecha_actividad->format('d/m/Y H:i') }}</td>
                <td>{{ $conv->ubicacion }}</td>
                <td>{{ $conv->habilidades->pluck('nombre')->join(', ') }}</td>
                <td>{{ $conv->cupos }}</td>
                <td>{{ $conv->plazo_postulacion->format('d/m/Y') }}</td>
                <td>
                    @if (in_array($conv->id, $postuladas))
                        <span class="text-sm font-bold text-primario">Ya postulaste</span>
                    @else
                        <form method="POST" action="{{ route('voluntario.postulaciones.store') }}">
                            @csrf
                            <input type="hidden" name="convocatoria_id" value="{{ $conv->id }}">
                            <button type="submit" class="btn-verde">Postular</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">No se encontraron convocatorias.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>