<x-layouts::app title="Mis constancias">
    <p class="mb-4 text-sm">Horas de voluntariado acumuladas: <strong>{{ $totalHoras }}</strong></p>

    @error('asistencia_id') <p class="error mb-4">{{ $message }}</p> @enderror

    <table class="tabla">
        <tr>
            <th>Actividad</th>
            <th>Organización</th>
            <th>Fecha</th>
            <th>Horas</th>
            <th>Código</th>
            <th>Acción</th>
        </tr>
        @forelse ($asistencias as $asis)
            <tr>
                <td>{{ $asis->postulacion->convocatoria->actividad }}</td>
                <td>{{ $asis->postulacion->convocatoria->organizacion->nombre }}</td>
                <td>{{ $asis->postulacion->convocatoria->fecha_actividad->format('d/m/Y') }}</td>
                <td>{{ $asis->horas }}</td>
                <td>{{ $asis->constancia ? $asis->constancia->codigo : 'Sin generar' }}</td>
                <td>
                    @if ($asis->constancia)
                        <a href="{{ route('voluntario.constancias.show', $asis->constancia) }}" class="enlace">Ver constancia</a>
                    @else
                        <form method="POST" action="{{ route('voluntario.constancias.store') }}" class="inline">
                            @csrf
                            <input type="hidden" name="asistencia_id" value="{{ $asis->id }}">
                            <button type="submit" class="btn-verde">Generar constancia</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Todavía no tienes actividades con asistencia registrada.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>