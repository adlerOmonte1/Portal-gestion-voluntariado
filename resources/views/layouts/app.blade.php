<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main>
        <header class="mb-6 border-b border-zinc-200 pb-4 dark:border-zinc-700">
            <p class="text-sm text-zinc-500">Portal de Gestión de Voluntariado</p>
            <h1 class="text-2xl font-bold">{{ $title ?? 'Inicio' }}</h1>
        </header>

        @if (session('ok'))
            <div class="mb-4 rounded border border-green-300 bg-green-50 p-3 text-green-800">
                {{ session('ok') }}
            </div>
        @endif

        {{ $slot }}

        <footer class="mt-10 border-t border-zinc-200 pt-4 text-center text-sm text-zinc-500 dark:border-zinc-700">
            Portal de Gestión de Voluntariado &copy; {{ date('Y') }} - Universidad de Huánuco
        </footer>
    </flux:main>
</x-layouts::app.sidebar>
