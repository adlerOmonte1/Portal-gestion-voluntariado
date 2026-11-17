<x-layouts::app title="Perfil del postulante">
    <div class="max-w-xl space-y-6">
        <div>
            <h2 class="text-lg font-bold text-secundario">{{ $postulacion->voluntario->user->name }}</h2>
            <p class="text-sm">Postuló a <strong>{{ $postulacion->convocatoria->actividad }}</strong> el {{ $postulacion->fecha_postulacion->format('d/m/Y H:i') }}</p>
        </div>

        @error('estado') <p class="error">{{ $message }}</p> @enderror

        <table class="tabla">
            <tr>
                <th>Correo</th>
                <td>{{ $postulacion->voluntario->user->email }}</td>
            </tr>
            <tr>
                <th>Teléfono</th>
                <td>{{ $postulacion->voluntario->telefono ?: 'No registrado' }}</td>
            </tr>
            <tr>
                <th>Edad</th>
                <td>{{ $postulacion->voluntario->fecha_nacimiento ? $postulacion->voluntario->fecha_nacimiento->age.' años' : 'No registrada' }}</td>
            </tr>
            <tr>
                <th>Habilidades</th>
                <td>
                    @forelse ($postulacion->voluntario->habilidades as $hab)
                        <span class="mr-2">
                            {{ $hab->nombre }}
                            @if (in_array($hab->id, $requeridas))
                                <strong class="text-primario">(la pide la convocatoria)</strong>
                            @endif
                        </span>
                    @empty
                        No registró habilidades.
                    @endforelse
                </td>
            </tr>
            <tr>
                <th>Intereses</th>
                <td>{{ $postulacion->voluntario->intereses->count() > 0 ? $postulacion->voluntario->intereses->pluck('nombre')->join(', ') : 'No registró intereses.' }}</td>
            </tr>
            <tr>
                <th>Experiencia en el portal</th>
                <td>{{ $actividades }} actividades con asistencia, {{ $horas }} horas acumuladas</td>
            </tr>
            <tr>
                <th>Estado de la postulación</th>
                <td>{{ ucfirst($postulacion->estado) }}</td>
            </tr>
            <tr>
                <th>Cupos disponibles</th>
                <td>{{ $cuposLibres > 0 ? $cuposLibres : 0 }} de {{ $postulacion->convocatoria->cupos }}</td>
            </tr>
        </table>

        <div>
            <h3 class="etiqueta">Biografía</h3>
            <p class="text-sm">{{ $postulacion->voluntario->biografia ?: 'El voluntario no escribió una biografía.' }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-4">
            @if ($postulacion->estado == 'pendiente' && $postulacion->convocatoria->estado == 'publicada')
                <form method="POST" action="{{ route('coordinador.postulaciones.update', $postulacion->id) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="estado" value="aprobada">
                    <button type="submit" class="btn-verde">Aprobar</button>
                </form>
                <form method="POST" action="{{ route('coordinador.postulaciones.update', $postulacion->id) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="estado" value="rechazada">
                    <button type="submit" class="btn-rojo">Rechazar</button>
                </form>
            @endif

            <a href="{{ route('coordinador.postulaciones.index') }}" class="enlace">Volver a postulaciones</a>
        </div>
    </div>
</x-layouts::app>