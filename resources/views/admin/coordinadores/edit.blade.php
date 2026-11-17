<x-layouts::app title="Editar coordinador">
    <form method="POST" action="{{ route('admin.coordinadores.update', $coordinador->id) }}" class="max-w-xl space-y-4">
        @csrf
        @method('PUT')

        <p class="text-sm">Estado actual: <strong>{{ $coordinador->activo ? 'Activo' : 'Inactivo' }}</strong></p>

        <div>
            <label for="name" class="etiqueta">Nombre completo</label>
            <input type="text" id="name" name="name" value="{{ old('name', $coordinador->user->name) }}" class="campo">
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="etiqueta">Correo</label>
            <input type="email" id="email" name="email" value="{{ old('email', $coordinador->user->email) }}" class="campo">
            @error('email') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="etiqueta">Nueva contraseña (dejar vacío para no cambiarla)</label>
            <input type="password" id="password" name="password" class="campo">
            @error('password') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="etiqueta">Confirmar contraseña</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="campo">
        </div>

        <div>
            <label for="organizacion_id" class="etiqueta">Organización</label>
            <select id="organizacion_id" name="organizacion_id" class="campo">
                <option value="">-- Seleccione --</option>
                @foreach ($organizaciones as $org)
                    <option value="{{ $org->id }}" @selected(old('organizacion_id', $coordinador->organizacion_id) == $org->id)>{{ $org->nombre }}</option>
                @endforeach
            </select>
            @error('organizacion_id') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="telefono" class="etiqueta">Teléfono</label>
            <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $coordinador->telefono) }}" maxlength="9" class="campo">
            @error('telefono') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="cargo" class="etiqueta">Cargo</label>
            <input type="text" id="cargo" name="cargo" value="{{ old('cargo', $coordinador->cargo) }}" class="campo">
            @error('cargo') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn">Guardar cambios</button>
        <a href="{{ route('admin.coordinadores.index') }}" class="ml-2 enlace">Volver</a>
    </form>
</x-layouts::app>