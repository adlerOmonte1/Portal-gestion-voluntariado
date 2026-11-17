<x-layouts::app title="Habilidades">
    <form method="POST" action="{{ route('admin.habilidades.store') }}" class="mb-6 flex flex-wrap items-end gap-4">
        @csrf
        <div>
            <label for="nombre" class="etiqueta">Nueva habilidad</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="campo">
        </div>
        <button type="submit" class="btn">Agregar</button>
    </form>

    @error('nombre') <p class="error mb-4">{{ $message }}</p> @enderror

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Voluntarios que la tienen</th>
            <th>Convocatorias que la piden</th>
            <th>Acciones</th>
        </tr>
        @forelse ($habilidades as $hab)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $hab->nombre }}</td>
                <td>{{ $hab->voluntarios_count }}</td>
                <td>{{ $hab->convocatorias_count }}</td>
                <td>
                    <a href="{{ route('admin.habilidades.edit', $hab->id) }}" class="enlace">Editar</a>

                    @if ($hab->voluntarios_count == 0 && $hab->convocatorias_count == 0)
                        <form method="POST" action="{{ route('admin.habilidades.destroy', $hab->id) }}" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta habilidad?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-2 btn-rojo">Eliminar</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No hay habilidades registradas.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>