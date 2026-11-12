<x-layouts::app title="Mis convocatorias">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm">Organización: <strong>{{ $coordinador->organizacion->nombre }}</strong></p>
        <a href="{{ route('coordinador.convocatorias.create') }}" class="btn">Nueva convocatoria</a>
    </div>

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Actividad</th>
            <th>Fecha</th>
            <th>Ubicación</th>
            <th>Cupos</th>
            <th>Postulantes</th>
            <th>Plazo</th>
            <th>Estado</th>
        </tr>
        @forelse ($convocatorias as $conv)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $conv->actividad }}</td>
                <td>{{ $conv->fecha_actividad->format('d/m/Y H:i') }}</td>
                <td>{{ $conv->ubicacion }}</td>
                <td>{{ $conv->cupos }}</td>
                <td>{{ $conv->postulaciones_count }}</td>
                <td>{{ $conv->plazo_postulacion->format('d/m/Y') }}</td>
                <td>{{ ucfirst($conv->estado) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8">Tu organización aún no tiene convocatorias.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>