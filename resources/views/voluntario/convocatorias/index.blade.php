<x-layouts::app title="Convocatorias disponibles">
    <form method="GET" action="{{ route('voluntario.convocatorias.index') }}" class="mb-6 flex flex-wrap items-end gap-4">
        <div>
            <label for="organizacion" class="etiqueta">Organización</label>
            <select id="organizacion" name="organizacion" class="campo">
                <option value="">Todas</option>
                @foreach ($organizaciones as $org)
                    <option value="{{ $org }}" @selected(request('organizacion') == $org)>{{ $org }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="ubicacion" class="etiqueta">Ubicación</label>
            <input type="text" id="ubicacion" name="ubicacion" value="{{ request('ubicacion') }}" class="campo">
        </div>

        <button type="submit" class="btn">Filtrar</button>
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
            <th>Acción</th>
        </tr>
        @forelse ($convocatorias as $conv)
            <tr>
                <td>{{ $conv['actividad'] }}</td>
                <td>{{ $conv['organizacion'] }}</td>
                <td>{{ $conv['fecha'] }}</td>
                <td>{{ $conv['ubicacion'] }}</td>
                <td>{{ $conv['habilidades'] }}</td>
                <td>{{ $conv['cupos'] }}</td>
                <td>
                    <form method="POST" action="{{ route('voluntario.postulaciones.store') }}">
                        @csrf
                        <input type="hidden" name="convocatoria_id" value="{{ $conv['id'] }}">
                        <button type="submit" class="btn-verde">Postular</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No se encontraron convocatorias.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>
