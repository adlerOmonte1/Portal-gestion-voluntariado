<x-layouts::app title="Mis postulaciones">
    <p class="mb-4 text-sm">Total de postulaciones: {{ $postulaciones->count() }}</p>

    @error('postulacion') <p class="error mb-4">{{ $message }}</p> @enderror

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Convocatoria</th>
            <th>Organización</th>
            <th>Fecha de actividad</th>
            <th>Fecha de postulación</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
        @forelse ($postulaciones as $post)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $post->convocatoria->actividad }}</td>
                <td>{{ $post->convocatoria->organizacion->nombre }}</td>
                <td>{{ $post->convocatoria->fecha_actividad->format('d/m/Y H:i') }}</td>
                <td>{{ $post->fecha_postulacion->format('d/m/Y H:i') }}</td>
                <td>{{ ucfirst($post->estado) }}</td>
                <td>
                    @if ($post->estado == 'pendiente')
                        <form method="POST" action="{{ route('voluntario.postulaciones.destroy', $post->id) }}" class="inline" onsubmit="return confirm('¿Seguro que deseas cancelar esta postulación?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-rojo">Cancelar</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">
                    Aún no tienes postulaciones.
                    <a href="{{ route('voluntario.convocatorias.index') }}" class="enlace">Ver convocatorias</a>
                </td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>