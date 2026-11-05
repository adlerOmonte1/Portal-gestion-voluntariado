<x-layouts::app title="Mis convocatorias">
    <div class="mb-4">
        <a href="{{ route('coordinador.convocatorias.create') }}" class="btn">Nueva convocatoria</a>
    </div>

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Actividad</th>
            <th>Fecha</th>
            <th>Ubicación</th>
            <th>Cupos</th>
            <th>Plazo</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @foreach ($convocatorias as $conv)
            <tr>
                <td>{{ $conv['id'] }}</td>
                <td>{{ $conv['actividad'] }}</td>
                <td>{{ $conv['fecha'] }}</td>
                <td>{{ $conv['ubicacion'] }}</td>
                <td>{{ $conv['cupos'] }}</td>
                <td>{{ $conv['plazo'] }}</td>
                <td>{{ ucfirst($conv['estado']) }}</td>
                <td>
                    <a href="#" class="enlace">Editar</a>
                    @if ($conv['estado'] == 'borrador')
                        <a href="#" class="ml-2 enlace">Publicar</a>
                    @endif
                    @if ($conv['estado'] == 'publicada')
                        <a href="#" class="ml-2 enlace-rojo">Cancelar</a>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</x-layouts::app>
