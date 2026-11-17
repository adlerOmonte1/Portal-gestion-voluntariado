<x-layouts::app title="Mis convocatorias">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm">Organización: <strong>{{ $coordinador->organizacion->nombre }}</strong></p>
        <a href="{{ route('coordinador.convocatorias.create') }}" class="btn">Nueva convocatoria</a>
    </div>

    @error('estado') <p class="error mb-4">{{ $message }}</p> @enderror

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
            <th>Acciones</th>
        </tr>
        @forelse ($convocatorias as $conv)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $conv->actividad }}</td>
                <td>{{ $conv->fecha_actividad->format('d/m/Y H:i') }}</td>
                <td>{{ $conv->ubicacion }}</td>
                <td>{{ $conv->cupos }}</td>
                <td>
                    <a href="{{ route('coordinador.postulaciones.index', ['convocatoria_id' => $conv->id]) }}" class="enlace">{{ $conv->postulaciones_count }}</a>
                </td>
                <td>{{ $conv->plazo_postulacion->format('d/m/Y') }}</td>
                <td>{{ ucfirst($conv->estado) }}</td>
                <td>
                    @if ($conv->estado == 'borrador' || $conv->estado == 'publicada')
                        <a href="{{ route('coordinador.convocatorias.edit', $conv) }}" class="enlace">Editar</a>
                    @endif

                    @if ($conv->estado == 'borrador')
                        <form method="POST" action="{{ route('coordinador.convocatorias.estado', $conv) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="publicada">
                            <button type="submit" class="ml-2 btn-verde">Publicar</button>
                        </form>
                    @endif

                    @if ($conv->estado == 'publicada')
                        <form method="POST" action="{{ route('coordinador.convocatorias.estado', $conv) }}" class="inline" onsubmit="return confirm('¿Seguro que deseas cancelar esta convocatoria?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="cancelada">
                            <button type="submit" class="ml-2 btn-rojo">Cancelar</button>
                        </form>
                    @endif

                    @if ($conv->estado == 'cancelada' || $conv->estado == 'finalizada')
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Tu organización aún no tiene convocatorias.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>