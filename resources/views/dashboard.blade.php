<x-layouts::app title="Inicio">
    <div class="space-y-6">
        <p>Hola, <strong>{{ $usuario->name }}</strong>. Este es el resumen de tu cuenta de {{ $usuario->rol }}.</p>

        @if ($aviso)
            <p class="error">{{ $aviso }}</p>
        @endif

        <div class="grid gap-4 md:grid-cols-3">
            @foreach ($tarjetas as $texto => $valor)
                <div class="rounded-xl border border-zinc-200 bg-white p-4">
                    <p class="text-sm text-zinc-500">{{ $texto }}</p>
                    <p class="text-2xl font-bold text-secundario">{{ $valor }}</p>
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-4">
            @foreach ($accesos as $texto => $enlace)
                <a href="{{ $enlace }}" class="btn">{{ $texto }}</a>
            @endforeach
        </div>
    </div>
</x-layouts::app>