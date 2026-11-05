<x-layouts::app title="Coordinadores">
    <div class="mb-4">
        <a href="{{ route('admin.coordinadores.create') }}" class="btn">Nuevo coordinador</a>
    </div>

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Organización</th>
            <th>Cargo</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @foreach ($coordinadores as $coord)
            <tr>
                <td>{{ $coord['id'] }}</td>
                <td>{{ $coord['nombre'] }}</td>
                <td>{{ $coord['correo'] }}</td>
                <td>{{ $coord['organizacion'] }}</td>
                <td>{{ $coord['cargo'] }}</td>
                <td>{{ $coord['activo'] ? 'Activo' : 'Inactivo' }}</td>
                <td>
                    <a href="#" class="text-blue-600 underline">Editar</a>
                    <a href="#" class="ml-2 text-red-600 underline">{{ $coord['activo'] ? 'Desactivar' : 'Activar' }}</a>
                </td>
            </tr>
        @endforeach
    </table>
</x-layouts::app>
