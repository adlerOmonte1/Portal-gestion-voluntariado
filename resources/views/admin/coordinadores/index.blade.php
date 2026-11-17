<x-layouts::app title="Coordinadores">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <form method="GET" action="{{ route('admin.coordinadores.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label for="buscar" class="etiqueta">Nombre o correo</label>
                <input type="text" id="buscar" name="buscar" value="{{ request('buscar') }}" class="campo">
            </div>

            <div>
                <label for="organizacion_id" class="etiqueta">Organización</label>
                <select id="organizacion_id" name="organizacion_id" class="campo">
                    <option value="">Todas</option>
                    @foreach ($organizaciones as $org)
                        <option value="{{ $org->id }}" @selected(request('organizacion_id') == $org->id)>{{ $org->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn">Buscar</button>
            <a href="{{ route('admin.coordinadores.index') }}" class="enlace">Limpiar</a>
        </form>

        <a href="{{ route('admin.coordinadores.create') }}" class="btn">Nuevo coordinador</a>
    </div>

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Organización</th>
            <th>Cargo</th>
            <th>Teléfono</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @forelse ($coordinadores as $coord)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $coord->user->name }}</td>
                <td>{{ $coord->user->email }}</td>
                <td>{{ $coord->organizacion->nombre }}</td>
                <td>{{ $coord->cargo }}</td>
                <td>{{ $coord->telefono }}</td>
                <td>{{ $coord->activo ? 'Activo' : 'Inactivo' }}</td>
                <td>
                    <a href="{{ route('admin.coordinadores.edit', $coord->id) }}" class="enlace">Editar</a>

                    <form method="POST" action="{{ route('admin.coordinadores.estado', $coord->id) }}" class="inline" onsubmit="return confirm('¿Seguro que deseas cambiar el estado de este coordinador?')">
                        @csrf
                        @method('PATCH')
                        @if ($coord->activo)
                            <button type="submit" class="ml-2 btn-rojo">Desactivar</button>
                        @else
                            <button type="submit" class="ml-2 btn-verde">Activar</button>
                        @endif
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">No se encontraron coordinadores.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>