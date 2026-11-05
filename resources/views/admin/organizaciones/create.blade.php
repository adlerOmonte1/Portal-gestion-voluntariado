<x-layouts::app title="Registrar organización">
    <form method="POST" action="{{ route('admin.organizaciones.store') }}" class="max-w-xl space-y-4">
        @csrf

        <div>
            <label for="nombre" class="etiqueta">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="campo">
            @error('nombre') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="ruc" class="etiqueta">RUC</label>
            <input type="text" id="ruc" name="ruc" value="{{ old('ruc') }}" maxlength="11" class="campo">
            @error('ruc') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="correo_contacto" class="etiqueta">Correo de contacto</label>
            <input type="email" id="correo_contacto" name="correo_contacto" value="{{ old('correo_contacto') }}" class="campo">
            @error('correo_contacto') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="descripcion" class="etiqueta">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3" class="campo">{{ old('descripcion') }}</textarea>
            @error('descripcion') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('admin.organizaciones.index') }}" class="ml-2 underline">Cancelar</a>
    </form>
</x-layouts::app>
