<x-layouts::app title="Mis postulaciones">
    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Convocatoria</th>
            <th>Organización</th>
            <th>Fecha de postulación</th>
            <th>Estado</th>
        </tr>
        @foreach ($postulaciones as $post)
            <tr>
                <td>{{ $post['id'] }}</td>
                <td>{{ $post['convocatoria'] }}</td>
                <td>{{ $post['organizacion'] }}</td>
                <td>{{ $post['fecha'] }}</td>
                <td>{{ ucfirst($post['estado']) }}</td>
            </tr>
        @endforeach
    </table>
</x-layouts::app>
