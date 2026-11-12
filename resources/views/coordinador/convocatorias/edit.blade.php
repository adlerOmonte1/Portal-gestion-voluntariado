<x-layouts::app title="Editar convocatoria">
    <form method="POST" action="{{ route('coordinador.convocatorias.update', $convocatoria) }}" class="max-w-xl space-y-4">
        @csrf
        @method('PUT')

        <p class="text-sm">Estado actual: <strong>{{ ucfirst($convocatoria->estado) }}</strong></p>

        <div>
            <label for="actividad" class="etiqueta">Actividad</label>
            <input type="text" id="actividad" name="actividad" value="{{ old('actividad', $convocatoria->actividad) }}" class="campo">
            @error('actividad') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="descripcion" class="etiqueta">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3" class="campo">{{ old('descripcion', $convocatoria->descripcion) }}</textarea>
            @error('descripcion') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="fecha_actividad" class="etiqueta">Fecha y hora de la actividad</label>
            <input type="datetime-local" id="fecha_actividad" name="fecha_actividad" value="{{ old('fecha_actividad', $convocatoria->fecha_actividad->format('Y-m-d\TH:i')) }}" class="campo">
            @error('fecha_actividad') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="ubicacion" class="etiqueta">Ubicación</label>
            <input type="text" id="ubicacion" name="ubicacion" value="{{ old('ubicacion', $convocatoria->ubicacion) }}" class="campo">
            @error('ubicacion') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="cupos" class="etiqueta">Cupos</label>
            <input type="number" id="cupos" name="cupos" value="{{ old('cupos', $convocatoria->cupos) }}" min="1" class="campo">
            @error('cupos') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="plazo_postulacion" class="etiqueta">Plazo de postulación</label>
            <input type="date" id="plazo_postulacion" name="plazo_postulacion" value="{{ old('plazo_postulacion', $convocatoria->plazo_postulacion->format('Y-m-d')) }}" class="campo">
            @error('plazo_postulacion') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="perfil_requerido" class="etiqueta">Perfil requerido</label>
            <textarea id="perfil_requerido" name="perfil_requerido" rows="2" class="campo">{{ old('perfil_requerido', $convocatoria->perfil_requerido) }}</textarea>
            @error('perfil_requerido') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <span class="etiqueta">Habilidades requeridas</span>
            @foreach ($habilidades as $hab)
                <label class="mr-4 inline-flex items-center gap-1 text-sm">
                    <input type="checkbox" name="habilidades[]" value="{{ $hab->id }}" @checked(in_array($hab->id, old('habilidades', $seleccionadas)))>
                    {{ $hab->nombre }}
                </label>
            @endforeach
            @error('habilidades.*') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn">Guardar cambios</button>
        <a href="{{ route('coordinador.convocatorias.index') }}" class="ml-2 enlace">Volver</a>
    </form>
</x-layouts::app>