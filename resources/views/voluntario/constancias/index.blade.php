<x-layouts::app title="Mis constancias">
    <table class="tabla">
        <tr>
            <th>Código</th>
            <th>Actividad</th>
            <th>Organización</th>
            <th>Fecha</th>
            <th>Horas</th>
            <th>Acción</th>
        </tr>
        @foreach ($constancias as $const)
            <tr>
                <td>{{ $const['codigo'] }}</td>
                <td>{{ $const['actividad'] }}</td>
                <td>{{ $const['organizacion'] }}</td>
                <td>{{ $const['fecha'] }}</td>
                <td>{{ $const['horas'] }}</td>
                <td><a href="#" class="text-blue-600 underline">Descargar</a></td>
            </tr>
        @endforeach
    </table>
</x-layouts::app>
