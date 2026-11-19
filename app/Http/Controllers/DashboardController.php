<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Constancia;
use App\Models\Convocatoria;
use App\Models\Coordinador;
use App\Models\Organizacion;
use App\Models\Postulacion;
use App\Models\Voluntario;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //Panel de inicio: tres numeros y accesos rapidos segun el rol del usuario.
    public function index(Request $request)
    {
        $usuario = $request->user();
        $aviso = null;

        if ($usuario->rol == 'administrador') {
            $tarjetas = [
                'Organizaciones activas' => Organizacion::where('activo', true)->count(),
                'Coordinadores activos' => Coordinador::where('activo', true)->count(),
                'Voluntarios registrados' => Voluntario::count(),
            ];
            $accesos = [
                'Nueva organizacion' => route('admin.organizaciones.create'),
                'Nuevo coordinador' => route('admin.coordinadores.create'),
                'Ver voluntarios' => route('admin.voluntarios.index'),
            ];
        } elseif ($usuario->rol == 'coordinador') {
            $coordinador = $usuario->coordinador;
            $tarjetas = [];
            $accesos = [];

            if (! $coordinador || ! $coordinador->activo || ! $coordinador->organizacion->activo) {
                $aviso = 'Tu cuenta de coordinador no esta activa. Comunicate con el administrador.';
            } else {
                $publicadas = Convocatoria::where('organizacion_id', $coordinador->organizacion_id)
                    ->where('estado', 'publicada')
                    ->pluck('id');

                $tarjetas = [
                    'Convocatorias publicadas' => $publicadas->count(),
                    'Postulaciones por evaluar' => Postulacion::whereIn('convocatoria_id', $publicadas)->where('estado', 'pendiente')->count(),
                    'Asistencias por registrar' => Convocatoria::whereIn('id', $publicadas)->where('fecha_actividad', '<=', now())->count(),
                ];
                $accesos = [
                    'Nueva convocatoria' => route('coordinador.convocatorias.create'),
                    'Ver postulaciones pendientes' => route('coordinador.postulaciones.index', ['estado' => 'pendiente']),
                    'Registrar asistencia' => route('coordinador.asistencias.index'),
                ];
            }
        } else {
            $voluntario = Voluntario::firstOrCreate(['user_id' => $usuario->id]);
            $postulacionIds = Postulacion::where('voluntario_id', $voluntario->id)->pluck('id');
            $asistencias = Asistencia::whereIn('postulacion_id', $postulacionIds)->where('asistio', true);

            $tarjetas = [
                'Mis postulaciones' => $postulacionIds->count(),
                'Horas de voluntariado' => $asistencias->sum('horas'),
                'Constancias generadas' => Constancia::whereIn('asistencia_id', $asistencias->pluck('id'))->count(),
            ];
            $accesos = [
                'Buscar convocatorias' => route('voluntario.convocatorias.index'),
                'Mis postulaciones' => route('voluntario.postulaciones.index'),
                'Mi perfil' => route('voluntario.perfil.edit'),
            ];
        }
        return view('dashboard', compact('usuario', 'tarjetas', 'accesos', 'aviso'));
    }
}