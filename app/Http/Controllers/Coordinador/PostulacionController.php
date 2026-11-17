<?php

namespace App\Http\Controllers\Coordinador;

use App\Models\Asistencia;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use Illuminate\Http\Request;

class PostulacionController extends BaseCoordinadorController
{
    public function index(Request $request)
    {
        $coordinador = $this->coordinadorActual($request);
        // convocatorias de la organizacion, para el filtro
        $convocatorias = Convocatoria::where('organizacion_id', $coordinador->organizacion_id)
            ->orderBy('fecha_actividad', 'desc')
            ->get();
        // postulaciones que llegaron a esas convocatorias
        $consulta = Postulacion::with('voluntario.user', 'voluntario.habilidades', 'convocatoria')
            ->whereIn('convocatoria_id', $convocatorias->pluck('id'))
            ->orderBy('fecha_postulacion', 'desc');
        if ($request->filled('convocatoria_id')) {
            $consulta->where('convocatoria_id', $request->convocatoria_id);
        }
        if ($request->filled('estado')) {
            $consulta->where('estado', $request->estado);
        }
        $postulaciones = $consulta->get();

        return view('coordinador.postulaciones.index', compact('convocatorias', 'postulaciones'));
    }

    public function show(Request $request, $id)
    {
        $coordinador = $this->coordinadorActual($request);
        $postulacion = Postulacion::with('voluntario.user', 'voluntario.habilidades', 'voluntario.intereses', 'convocatoria.habilidades')
            ->findOrFail($id);
        $this->verificarOrganizacion($coordinador, $postulacion->convocatoria);

        // habilidades que pide la convocatoria, para marcar las que tiene el voluntario
        $requeridas = $postulacion->convocatoria->habilidades->pluck('id')->toArray();
        // historial del voluntario: actividades donde asistio y horas acumuladas
        $postulacionIds = Postulacion::where('voluntario_id', $postulacion->voluntario_id)->pluck('id');
        $asistencias = Asistencia::whereIn('postulacion_id', $postulacionIds)->where('asistio', true)->get();
        $actividades = $asistencias->count();
        $horas = $asistencias->sum('horas');
        // cupos que quedan en la convocatoria
        $aprobados = $postulacion->convocatoria->postulaciones()->where('estado', 'aprobada')->count();
        $cuposLibres = $postulacion->convocatoria->cupos - $aprobados;

        return view('coordinador.postulaciones.show', compact('postulacion', 'requeridas', 'actividades', 'horas', 'cuposLibres'));
    }

    public function update(Request $request, $id)
    {
        $coordinador = $this->coordinadorActual($request);

        $request->validate([
            'estado' => 'required|in:aprobada,rechazada',
        ]);
        $postulacion = Postulacion::findOrFail($id);
        $convocatoria = $postulacion->convocatoria;

        $this->verificarOrganizacion($coordinador, $convocatoria);
        if ($postulacion->estado != 'pendiente') {
            return back()->withErrors(['estado' => 'Esta postulacion ya fue evaluada.']);
        }
        // solo se evaluan postulaciones de convocatorias publicadas
        if ($convocatoria->estado != 'publicada') {
            return back()->withErrors(['estado' => 'La convocatoria esta '.$convocatoria->estado.', ya no se pueden evaluar postulaciones.']);
        }
        // antes de aprobar se revisa que queden cupos
        if ($request->estado == 'aprobada') {
            $aprobados = $convocatoria->postulaciones()->where('estado', 'aprobada')->count();

            if ($aprobados >= $convocatoria->cupos) {
                return back()->withErrors(['estado' => 'No quedan cupos en "'.$convocatoria->actividad.'".']);
            }
        }
        $postulacion->update([
            'estado' => $request->estado,
            'fecha_evaluacion' => now(),
        ]);

        return back()->with('ok', 'La postulacion de '.$postulacion->voluntario->user->name.' fue '.$request->estado.'.');
    }
}