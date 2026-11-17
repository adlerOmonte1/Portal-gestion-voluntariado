<x-layouts::app title="Detalle de la convocatoria">
    <div class="max-w-xl space-y-6">
        <div>
            <h2 class="text-lg font-bold text-secundario">{{ $convocatoria->actividad }}</h2>
            <p class="text-sm">{{ $convocatoria->organizacion->nombre }} - {{ $convocatoria->organizacion->correo_contacto }}</p>
        </div>

        <table class="tabla">
            <tr>
                <th>Fecha y hora</th>
                <td>{{ $convocatoria->fecha_actividad->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Ubicación</th>
                <td>{{ $convocatoria->ubicacion }}</td>
            </tr>
            <tr>
                <th>Cupos</th>
                <td>{{ $convocatoria->cupos }} en total, {{ $cuposLibres > 0 ? $cuposLibres : 0 }} disponibles</td>
            </tr>
            <tr>
                <th>Postula hasta</th>
                <td>{{ $convocatoria->plazo_postulacion->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Perfil requerido</th>
                <td>{{ $convocatoria->perfil_requerido ?: 'No se indica un perfil especial.' }}</td>
            </tr>
            <tr>
                <th>Habilidades</th>
                <td>
                    @forelse ($convocatoria->habilidades as $hab)
                        <span class="mr-2">
                            {{ $hab->nombre }}
                            @if (in_array($hab->id, $misHabilidades))
                                <strong class="text-primario">(la tienes)</strong>
                            @endif
                        </span>
                    @empty
                        No pide habilidades especiales.
                    @endforelse
                </td>
            </tr>
        </table>

        <div>
            <h3 class="etiqueta">Descripción</h3>
            <p class="text-sm">{{ $convocatoria->descripcion }}</p>
        </div>

        @if ($convocatoria->organizacion->descripcion)
            <div>
                <h3 class="etiqueta">Sobre la organización</h3>
                <p class="text-sm">{{ $convocatoria->organizacion->descripcion }}</p>
            </div>
        @endif

        @error('convocatoria_id') <p class="error">{{ $message }}</p> @enderror

        <div class="flex flex-wrap items-center gap-4">
            @if ($postulacion)
                <p class="text-sm font-bold text-primario">Ya postulaste. Estado: {{ ucfirst($postulacion->estado) }}</p>
            @elseif ($cuposLibres <= 0)
                <p class="error">Ya no quedan cupos en esta convocatoria.</p>
            @else
                <form method="POST" action="{{ route('voluntario.postulaciones.store') }}">
                    @csrf
                    <input type="hidden" name="convocatoria_id" value="{{ $convocatoria->id }}">
                    <button type="submit" class="btn">Postular a esta convocatoria</button>
                </form>
            @endif

            <a href="{{ route('voluntario.convocatorias.index') }}" class="enlace">Volver a convocatorias</a>
        </div>
    </div>
</x-layouts::app>