<x-layouts::app title="Editar habilidad">
    <form method="POST" action="{{ route('admin.habilidades.update', $habilidad->id) }}" class="max-w-xl space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre" class="etiqueta">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $habilidad->nombre) }}" class="campo">
            @error('nombre') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn">Guardar cambios</button>
        <a href="{{ route('admin.habilidades.index') }}" class="ml-2 enlace">Volver</a>
    </form>
</x-layouts::app>