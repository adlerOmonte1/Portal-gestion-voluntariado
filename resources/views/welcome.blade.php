<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Gestión de Voluntariado</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <style>
        body { margin: 0; font-family: Arial, sans-serif; color: #1F2937; background: #F5F7F5; }
        .contenedor { max-width: 900px; margin: 0 auto; padding: 0 20px; }
        .cabecera { background: #fff; border-bottom: 4px solid #F59E0B; }
        .cabecera .contenedor { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding-top: 14px; padding-bottom: 14px; }
        .marca { font-weight: bold; color: #2E7D32; font-size: 18px; text-decoration: none; }
        .menu a { margin-left: 14px; color: #1E3A5F; font-size: 14px; }
        .boton { display: inline-block; background: #2E7D32; color: #fff; padding: 10px 18px; border-radius: 4px; text-decoration: none; font-size: 14px; }
        .boton:hover { background: #1B5E20; }
        h1 { color: #1E3A5F; font-size: 28px; margin: 36px 0 10px; }
        h2 { color: #1E3A5F; font-size: 20px; margin-top: 36px; }
        .tarjeta { background: #fff; border: 1px solid #e5e5e5; border-left: 4px solid #2E7D32; padding: 14px 16px; margin-bottom: 12px; }
        .tarjeta strong { display: block; margin-bottom: 4px; }
        .tarjeta span { font-size: 13px; color: #555; }
        .pie { text-align: center; font-size: 13px; color: #1E3A5F; padding: 20px 0; margin-top: 40px; border-top: 1px solid #ddd; }
    </style>
</head>
<body>
    <header class="cabecera">
        <div class="contenedor">
            <a href="{{ route('home') }}" class="marca">Portal de Gestión de Voluntariado</a>
            <nav class="menu">
                <a href="{{ route('verificar') }}">Verificar constancia</a>
                @auth
                    <a href="{{ route('dashboard') }}">Ir a mi panel</a>
                @else
                    <a href="{{ route('login') }}">Iniciar sesión</a>
                    <a href="{{ route('register') }}">Registrarse</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="contenedor">
        <h1>Encuentra dónde ayudar en Huánuco</h1>
        <p>Las organizaciones publican sus actividades de voluntariado, tú postulas, asistes y recibes tu constancia.</p>

        @guest
            <a href="{{ route('register') }}" class="boton">Quiero ser voluntario</a>
        @endguest

        <h2>Convocatorias abiertas</h2>

        @forelse ($convocatorias as $conv)
            <div class="tarjeta">
                <strong>{{ $conv->actividad }}</strong>
                <span>{{ $conv->organizacion->nombre }} - {{ $conv->fecha_actividad->format('d/m/Y') }} - {{ $conv->ubicacion }} - Postula hasta el {{ $conv->plazo_postulacion->format('d/m/Y') }}</span>
            </div>
        @empty
            <p>Por ahora no hay convocatorias abiertas.</p>
        @endforelse
    </main>

    <footer class="pie">Portal de Gestión de Voluntariado &copy; {{ date('Y') }} - Universidad de Huánuco</footer>
</body>
</html>