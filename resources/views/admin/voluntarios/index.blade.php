<x-layouts::app title="Voluntarios">
    <form method="GET" action="{{ route('admin.voluntarios.index') }}" class="mb-6 flex flex-wrap items-end gap-4">
        <div>
            <label for="buscar" class="etiqueta">Nombre o correo</label>
            <input type="text" id="buscar" name="buscar" value="{{ request('buscar') }}" class="campo">
        </div>

        <button type="submit" class="btn">Buscar</button>
        <a href="{{ route('admin.voluntarios.index') }}" class="enlace">Limpiar</a>
    </form>

    <p class="mb-4 text-sm">Total de voluntarios: {{ $voluntarios->count() }}</p>

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Habilidades</th>
            <th>Postulaciones</th>
            <th>Horas acumuladas</th>
            <th>Registrado el</th>
        </tr>
        @forelse ($voluntarios as $vol)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $vol->user->name }}</td>
                <td>{{ $vol->user->email }}</td>
                <td>{{ $vol->telefono ?: '-' }}</td>
                <td>{{ $vol->habilidades->count() > 0 ? $vol->habilidades->pluck('nombre')->join(', ') : '-' }}</td>
                <td>{{ $vol->postulaciones_count }}</td>
                <td>{{ $horas[$vol->id] }}</td>
                <td>{{ $vol->user->created_at->format('d/m/Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8">No se encontraron voluntarios.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>