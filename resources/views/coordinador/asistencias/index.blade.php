<x-layouts::app title="Registro de asistencia">
    <form method="POST" action="{{ route('coordinador.asistencias.store') }}" class="space-y-4">
        @csrf

        <div class="max-w-xl">
            <label for="convocatoria_id" class="etiqueta">Actividad</label>
            <select id="convocatoria_id" name="convocatoria_id" class="campo">
                <option value="">-- Seleccione --</option>
                @foreach ($convocatorias as $conv)
                    <option value="{{ $conv['id'] }}" @selected(old('convocatoria_id') == $conv['id'])>{{ $conv['actividad'] }}</option>
                @endforeach
            </select>
            @error('convocatoria_id') <p class="error">{{ $message }}</p> @enderror
        </div>

        <table class="tabla">
            <tr>
                <th>Asistió</th>
                <th>Voluntario</th>
                <th>DNI</th>
                <th>Correo</th>
            </tr>
            @foreach ($voluntarios as $vol)
                <tr>
                    <td><input type="checkbox" name="asistentes[]" value="{{ $vol['id'] }}" @checked(in_array($vol['id'], old('asistentes', [])))></td>
                    <td>{{ $vol['nombre'] }}</td>
                    <td>{{ $vol['dni'] }}</td>
                    <td>{{ $vol['correo'] }}</td>
                </tr>
            @endforeach
        </table>
        @error('asistentes') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Guardar asistencia</button>
    </form>
</x-layouts::app>
