<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Constancia {{ $constancia->codigo }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1F2937; background: #F5F7F5; margin: 0; padding: 30px; }
        .hoja { max-width: 750px; margin: 0 auto; background: #fff; border: 8px solid #2E7D32; padding: 40px; }
        .titulo { text-align: center; color: #1E3A5F; border-bottom: 4px solid #F59E0B; padding-bottom: 10px; }
        .texto { font-size: 18px; line-height: 1.7; text-align: justify; }
        .datos { margin-top: 30px; font-size: 14px; color: #1E3A5F; }
        .botones { max-width: 750px; margin: 0 auto 15px auto; }
        .botones a, .botones button { background: #2E7D32; color: #fff; border: none; padding: 8px 16px; font-size: 14px; text-decoration: none; cursor: pointer; }
        @media print {
            body { background: #fff; padding: 0; }
            .botones { display: none; }
        }
    </style>
</head>
<body>
    <div class="botones">
        <button onclick="window.print()">Imprimir o guardar PDF</button>
        <a href="{{ route('voluntario.constancias.index') }}">Volver</a>
    </div>

    <div class="hoja">
        <p style="text-align: center; color: #2E7D32; margin: 0;">Portal de Gestión de Voluntariado</p>
        <h1 class="titulo">CONSTANCIA DE VOLUNTARIADO</h1>

        <p class="texto">
            La organización <strong>{{ $constancia->asistencia->postulacion->convocatoria->organizacion->nombre }}</strong>
            deja constancia de que <strong>{{ $constancia->asistencia->postulacion->voluntario->user->name }}</strong>
            participó como voluntario(a) en la actividad
            <strong>"{{ $constancia->asistencia->postulacion->convocatoria->actividad }}"</strong>,
            realizada el {{ $constancia->asistencia->postulacion->convocatoria->fecha_actividad->format('d/m/Y') }}
            en {{ $constancia->asistencia->postulacion->convocatoria->ubicacion }},
            con una duración de <strong>{{ $constancia->horas }} horas</strong>.
        </p>

        <div class="datos">
            <p>Fecha de emisión: {{ $constancia->fecha_emision->format('d/m/Y') }}</p>
            <p>Código de verificación: <strong>{{ $constancia->codigo }}</strong></p>
            <p>Verifique esta constancia en: {{ route('verificar', ['codigo' => $constancia->codigo]) }}</p>
        </div>
    </div>
</body>
</html>