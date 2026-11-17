<x-layouts::app title="Organizaciones">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <form method="GET" action="{{ route('admin.organizaciones.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label for="buscar" class="etiqueta">Nombre o RUC</label>
                <input type="text" id="buscar" name="buscar" value="{{ request('buscar') }}" class="campo">
            </div>

            <div>
                <label for="estado" class="etiqueta">Estado</label>
                <select id="estado" name="estado" class="campo">
                    <option value="">Todos</option>
                    <option value="activo" @selected(request('estado') == 'activo')>Activo</option>
                    <option value="inactivo" @selected(request('estado') == 'inactivo')>Inactivo</option>
                </select>
            </div>

            <button type="submit" class="btn">Buscar</button>
            <a href="{{ route('admin.organizaciones.index') }}" class="enlace">Limpiar</a>
        </form>

        <a href="{{ route('admin.organizaciones.create') }}" class="btn">Nueva organización</a>
    </div>

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>RUC</th>
            <th>Correo de contacto</th>
            <th>Coordinadores</th>
            <th>Convocatorias</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @forelse ($organizaciones as $org)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $org->nombre }}</td>
                <td>{{ $org->ruc }}</td>
                <td>{{ $org->correo_contacto }}</td>
                <td>{{ $org->coordinadores_count }}</td>
                <td>{{ $org->convocatorias_count }}</td>
                <td>{{ $org->activo ? 'Activo' : 'Inactivo' }}</td>
                <td>
                    <a href="{{ route('admin.organizaciones.edit', $org->id) }}" class="enlace">Editar</a>

                    <form method="POST" action="{{ route('admin.organizaciones.estado', $org->id) }}" class="inline" onsubmit="return confirm('¿Seguro que deseas cambiar el estado de esta organización?')">
                        @csrf
                        @method('PATCH')
                        @if ($org->activo)
                            <button type="submit" class="ml-2 btn-rojo">Desactivar</button>
                        @else
                            <button type="submit" class="ml-2 btn-verde">Activar</button>
                        @endif
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">No se encontraron organizaciones.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>