<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use Illuminate\Http\Request;

class PostulacionController extends Controller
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

    public function update(Request $request, $id)
    {
        $coordinador = $this->coordinadorActual($request);

        $request->validate([
            'estado' => 'required|in:aprobada,rechazada',
        ]);

        $postulacion = Postulacion::findOrFail($id);
        $convocatoria = $postulacion->convocatoria;

        if ($convocatoria->organizacion_id != $coordinador->organizacion_id) {
            abort(403, 'Esta postulacion no pertenece a tu organizacion.');
        }

        if ($postulacion->estado != 'pendiente') {
            return back()->withErrors(['estado' => 'Esta postulacion ya fue evaluada.']);
        }

        if ($convocatoria->estado == 'cancelada') {
            return back()->withErrors(['estado' => 'La convocatoria fue cancelada, no se pueden evaluar postulaciones.']);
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

    // devuelve el coordinador del usuario o corta con 403 si no tiene organizacion
    private function coordinadorActual(Request $request)
    {
        $coordinador = $request->user()->coordinador;

        if (! $coordinador) {
            abort(403, 'Tu usuario no esta asignado a una organizacion.');
        }

        return $coordinador;
    }
}