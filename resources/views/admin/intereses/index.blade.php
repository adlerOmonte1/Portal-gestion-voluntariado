<x-layouts::app title="Intereses">
    <form method="POST" action="{{ route('admin.intereses.store') }}" class="mb-6 flex flex-wrap items-end gap-4">
        @csrf
        <div>
            <label for="nombre" class="etiqueta">Nuevo interés</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="campo">
        </div>
        <button type="submit" class="btn">Agregar</button>
    </form>

    @error('nombre') <p class="error mb-4">{{ $message }}</p> @enderror

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Voluntarios que lo tienen</th>
            <th>Acciones</th>
        </tr>
        @forelse ($intereses as $int)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $int->nombre }}</td>
                <td>{{ $int->voluntarios_count }}</td>
                <td>
                    <a href="{{ route('admin.intereses.edit', $int->id) }}" class="enlace">Editar</a>

                    @if ($int->voluntarios_count == 0)
                        <form method="POST" action="{{ route('admin.intereses.destroy', $int->id) }}" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar este interés?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-2 btn-rojo">Eliminar</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No hay intereses registrados.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>