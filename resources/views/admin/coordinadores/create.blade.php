<x-layouts::app title="Registrar coordinador">
    <form method="POST" action="{{ route('admin.coordinadores.store') }}" class="max-w-xl space-y-4">
        @csrf

        <div>
            <label for="name" class="etiqueta">Nombre completo</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" class="campo">
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="etiqueta">Correo</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="campo">
            @error('email') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="etiqueta">Contraseña</label>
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
                    <option value="{{ $org['id'] }}" @selected(old('organizacion_id') == $org['id'])>{{ $org['nombre'] }}</option>
                @endforeach
            </select>
            @error('organizacion_id') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="telefono" class="etiqueta">Teléfono</label>
            <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}" maxlength="9" class="campo">
            @error('telefono') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="cargo" class="etiqueta">Cargo</label>
            <input type="text" id="cargo" name="cargo" value="{{ old('cargo') }}" class="campo">
            @error('cargo') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('admin.coordinadores.index') }}" class="ml-2 underline">Cancelar</a>
    </form>
</x-layouts::app>
