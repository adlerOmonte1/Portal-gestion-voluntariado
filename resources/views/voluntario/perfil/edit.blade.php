<x-layouts::app title="Mi perfil">
    <form method="POST" action="{{ route('voluntario.perfil.update') }}" class="max-w-xl space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="etiqueta">Nombre</label>
            <input type="text" value="{{ auth()->user()->name }}" class="campo" disabled>
        </div>
        <div>
            <label class="etiqueta">Correo</label>
            <input type="email" value="{{ auth()->user()->email }}" class="campo" disabled>
        </div>
        <div>
            <label for="telefono" class="etiqueta">Teléfono</label>
            <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $voluntario->telefono) }}" class="campo">
            @error('telefono') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="fecha_nacimiento" class="etiqueta">Fecha de nacimiento</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $voluntario->fecha_nacimiento ? $voluntario->fecha_nacimiento->format('Y-m-d') : '') }}" class="campo">
            @error('fecha_nacimiento') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="biografia" class="etiqueta">Biografía</label>
            <textarea id="biografia" name="biografia" rows="3" class="campo">{{ old('biografia', $voluntario->biografia) }}</textarea>
            @error('biografia') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <span class="etiqueta">Habilidades</span>
            @foreach ($habilidades as $hab)
                <label class="mr-4 inline-flex items-center gap-1 text-sm">
                    <input type="checkbox" name="habilidades[]" value="{{ $hab->id }}" @checked(in_array($hab->id, old('habilidades', $misHabilidades)))>
                    {{ $hab->nombre }}
                </label>
            @endforeach
            @error('habilidades.*') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <span class="etiqueta">Intereses</span>
            @foreach ($intereses as $int)
                <label class="mr-4 inline-flex items-center gap-1 text-sm">
                    <input type="checkbox" name="intereses[]" value="{{ $int->id }}" @checked(in_array($int->id, old('intereses', $misIntereses)))>
                    {{ $int->nombre }}
                </label>
            @endforeach
            @error('intereses.*') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn">Guardar perfil</button>
    </form>
</x-layouts::app>