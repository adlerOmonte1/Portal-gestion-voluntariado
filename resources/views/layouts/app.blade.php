<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main>
        <header class="mb-6 border-b-4 border-acento pb-4">
            <p class="text-sm text-primario">Portal de Gestión de Voluntariado</p>
            <h1 class="text-2xl font-bold text-secundario">{{ $title ?? 'Inicio' }}</h1>
        </header>

        @if (session('ok'))
            <div class="alerta-ok">
                {{ session('ok') }}
            </div>
        @endif

        {{ $slot }}

        <footer class="mt-10 border-t border-zinc-300 pt-4 text-center text-sm text-secundario">
            Portal de Gestión de Voluntariado &copy; {{ date('Y') }} - Universidad de Huánuco
        </footer>
    </flux:main>
</x-layouts::app.sidebar>
