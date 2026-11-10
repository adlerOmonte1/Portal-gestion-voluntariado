<x-layouts::app title="Mis postulaciones">
    <p class="mb-4 text-sm">Total de postulaciones: {{ $postulaciones->count() }}</p>

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Convocatoria</th>
            <th>Organización</th>
            <th>Fecha de actividad</th>
            <th>Fecha de postulación</th>
            <th>Estado</th>
        </tr>
        @forelse ($postulaciones as $post)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $post->convocatoria->actividad }}</td>
                <td>{{ $post->convocatoria->organizacion->nombre }}</td>
                <td>{{ $post->convocatoria->fecha_actividad->format('d/m/Y H:i') }}</td>
                <td>{{ $post->fecha_postulacion->format('d/m/Y H:i') }}</td>
                <td>{{ ucfirst($post->estado) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    Aún no tienes postulaciones.
                    <a href="{{ route('voluntario.convocatorias.index') }}" class="enlace">Ver convocatorias</a>
                </td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>