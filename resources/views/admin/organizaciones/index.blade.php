<x-layouts::app title="Organizaciones">
    <div class="mb-4">
        <a href="{{ route('admin.organizaciones.create') }}" class="btn">Nueva organización</a>
    </div>

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>RUC</th>
            <th>Correo de contacto</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @foreach ($organizaciones as $org)
            <tr>
                <td>{{ $org['id'] }}</td>
                <td>{{ $org['nombre'] }}</td>
                <td>{{ $org['ruc'] }}</td>
                <td>{{ $org['correo'] }}</td>
                <td>{{ $org['activo'] ? 'Activo' : 'Inactivo' }}</td>
                <td>
                    <a href="#" class="text-blue-600 underline">Editar</a>
                    <a href="#" class="ml-2 text-red-600 underline">{{ $org['activo'] ? 'Desactivar' : 'Activar' }}</a>
                </td>
            </tr>
        @endforeach
    </table>
</x-layouts::app>
