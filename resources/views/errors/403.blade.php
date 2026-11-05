<!DOCTYPE html>
<html lang="es">
    <head>
        @include('partials.head', ['title' => 'Acceso denegado'])
    </head>
    <body class="flex min-h-screen items-center justify-center bg-fondo text-texto">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-secundario">403</h1>
            <p class="mt-2 text-lg">{{ $exception->getMessage() ?: 'Acceso denegado.' }}</p>

            @auth
                <p class="mt-1 text-sm">Ingresaste como {{ ucfirst(auth()->user()->rol) }}.</p>
                <a href="{{ route('dashboard') }}" class="btn mt-6">Volver a mi panel</a>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="btn mt-6">Iniciar sesión</a>
            @endguest
        </div>
    </body>
</html>
