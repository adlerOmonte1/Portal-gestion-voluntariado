<x-layouts::auth title="Verificar constancia">
    <div class="space-y-4">
        <h1 class="text-xl font-bold text-secundario">Verificar constancia</h1>
        <p class="text-sm">Ingresa el código que aparece en la constancia.</p>

        <form method="GET" action="{{ route('verificar') }}" class="space-y-3">
            <input type="text" name="codigo" value="{{ request('codigo') }}" placeholder="VOL-XXXXXXXX" class="campo">
            @error('codigo') <p class="error">{{ $message }}</p> @enderror
            <button type="submit" class="btn">Verificar</button>
        </form>

        @if ($buscado && $constancia)
            <div class="alerta-ok">
                <p><strong>Constancia válida</strong></p>
                <p>Voluntario: {{ $constancia->asistencia->postulacion->voluntario->user->name }}</p>
                <p>Actividad: {{ $constancia->asistencia->postulacion->convocatoria->actividad }}</p>
                <p>Organización: {{ $constancia->asistencia->postulacion->convocatoria->organizacion->nombre }}</p>
                <p>Fecha: {{ $constancia->asistencia->postulacion->convocatoria->fecha_actividad->format('d/m/Y') }}</p>
                <p>Horas: {{ $constancia->horas }}</p>
            </div>
        @endif

        @if ($buscado && ! $constancia)
            <p class="error">No existe una constancia con el código "{{ request('codigo') }}".</p>
        @endif

        <a href="{{ route('home') }}" class="enlace text-sm">Volver al inicio</a>
    </div>
</x-layouts::auth>