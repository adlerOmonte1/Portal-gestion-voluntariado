<x-layouts::app title="Nueva convocatoria">
    <form method="POST" action="{{ route('coordinador.convocatorias.store') }}" class="max-w-xl space-y-4">
        @csrf

        <div>
            <label for="actividad" class="etiqueta">Actividad</label>
            <input type="text" id="actividad" name="actividad" value="{{ old('actividad') }}" class="campo">
            @error('actividad') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="descripcion" class="etiqueta">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3" class="campo">{{ old('descripcion') }}</textarea>
            @error('descripcion') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="fecha_actividad" class="etiqueta">Fecha y hora de la actividad</label>
            <input type="datetime-local" id="fecha_actividad" name="fecha_actividad" value="{{ old('fecha_actividad') }}" class="campo">
            @error('fecha_actividad') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="ubicacion" class="etiqueta">Ubicación</label>
            <input type="text" id="ubicacion" name="ubicacion" value="{{ old('ubicacion') }}" class="campo">
            @error('ubicacion') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="cupos" class="etiqueta">Cupos</label>
            <input type="number" id="cupos" name="cupos" value="{{ old('cupos') }}" min="1" class="campo">
            @error('cupos') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="plazo_postulacion" class="etiqueta">Plazo de postulación</label>
            <input type="date" id="plazo_postulacion" name="plazo_postulacion" value="{{ old('plazo_postulacion') }}" class="campo">
            @error('plazo_postulacion') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="perfil_requerido" class="etiqueta">Perfil requerido</label>
            <textarea id="perfil_requerido" name="perfil_requerido" rows="2" class="campo">{{ old('perfil_requerido') }}</textarea>
            @error('perfil_requerido') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <span class="etiqueta">Habilidades requeridas</span>
            @foreach ($habilidades as $hab)
                <label class="mr-4 inline-flex items-center gap-1 text-sm">
                    <input type="checkbox" name="habilidades[]" value="{{ $hab->id }}" @checked(in_array($hab->id, old('habilidades', [])))>
                    {{ $hab->nombre }}
                </label>
            @endforeach
            @error('habilidades.*') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="estado" class="etiqueta">Guardar como</label>
            <select id="estado" name="estado" class="campo">
                <option value="borrador" @selected(old('estado') == 'borrador')>Borrador (no la ven los voluntarios)</option>
                <option value="publicada" @selected(old('estado') == 'publicada')>Publicada</option>
            </select>
            @error('estado') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('coordinador.convocatorias.index') }}" class="ml-2 enlace">Cancelar</a>
    </form>
</x-layouts::app>
