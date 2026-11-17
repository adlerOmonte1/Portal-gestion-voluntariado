<x-layouts::app title="Postulaciones recibidas">
    <form method="GET" action="{{ route('coordinador.postulaciones.index') }}" class="mb-6 flex flex-wrap items-end gap-4">
        <div>
            <label for="convocatoria_id" class="etiqueta">Convocatoria</label>
            <select id="convocatoria_id" name="convocatoria_id" class="campo">
                <option value="">Todas</option>
                @foreach ($convocatorias as $conv)
                    <option value="{{ $conv->id }}" @selected(request('convocatoria_id') == $conv->id)>{{ $conv->actividad }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="estado" class="etiqueta">Estado</label>
            <select id="estado" name="estado" class="campo">
                <option value="">Todos</option>
                <option value="pendiente" @selected(request('estado') == 'pendiente')>Pendiente</option>
                <option value="aprobada" @selected(request('estado') == 'aprobada')>Aprobada</option>
                <option value="rechazada" @selected(request('estado') == 'rechazada')>Rechazada</option>
            </select>
        </div>

        <button type="submit" class="btn">Filtrar</button>
        <a href="{{ route('coordinador.postulaciones.index') }}" class="enlace">Limpiar</a>
    </form>

    @error('estado') <p class="error mb-4">{{ $message }}</p> @enderror

    <table class="tabla">
        <tr>
            <th>#</th>
            <th>Voluntario</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Habilidades</th>
            <th>Convocatoria</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @forelse ($postulaciones as $post)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <a href="{{ route('coordinador.postulaciones.show', $post->id) }}" class="enlace">{{ $post->voluntario->user->name }}</a>
                </td>
                <td>{{ $post->voluntario->user->email }}</td>
                <td>{{ $post->voluntario->telefono }}</td>
                <td>{{ $post->voluntario->habilidades->pluck('nombre')->join(', ') }}</td>
                <td>{{ $post->convocatoria->actividad }}</td>
                <td>{{ $post->fecha_postulacion->format('d/m/Y H:i') }}</td>
                <td>{{ ucfirst($post->estado) }}</td>
                <td>
                    @if ($post->estado == 'pendiente' && $post->convocatoria->estado == 'publicada')
                        <form method="POST" action="{{ route('coordinador.postulaciones.update', $post->id) }}" class="inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="estado" value="aprobada">
                            <button type="submit" class="btn-verde">Aprobar</button>
                        </form>
                        <form method="POST" action="{{ route('coordinador.postulaciones.update', $post->id) }}" class="inline">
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
        @empty
            <tr>
                <td colspan="9">No hay postulaciones para mostrar.</td>
            </tr>
        @endforelse
    </table>
</x-layouts::app>