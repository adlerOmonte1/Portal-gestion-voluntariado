<x-layouts::app title="Postulaciones recibidas">
    @error('estado') <p class="error mb-4">{{ $message }}</p> @enderror

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Voluntario</th>
            <th>Correo</th>
            <th>Convocatoria</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @foreach ($postulaciones as $post)
            <tr>
                <td>{{ $post['id'] }}</td>
                <td>{{ $post['voluntario'] }}</td>
                <td>{{ $post['correo'] }}</td>
                <td>{{ $post['convocatoria'] }}</td>
                <td>{{ $post['fecha'] }}</td>
                <td>{{ ucfirst($post['estado']) }}</td>
                <td>
                    @if ($post['estado'] == 'pendiente')
                        <form method="POST" action="{{ route('coordinador.postulaciones.update', $post['id']) }}" class="inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="estado" value="aprobada">
                            <button type="submit" class="btn-verde">Aprobar</button>
                        </form>
                        <form method="POST" action="{{ route('coordinador.postulaciones.update', $post['id']) }}" class="inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="estado" value="rechazada">
                            <button type="submit" class="btn-rojo">Rechazar</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</x-layouts::app>
