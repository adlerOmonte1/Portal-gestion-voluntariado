<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Asistencia;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index(Request $request)
    {
        $coordinador = $this->coordinadorActual($request);

        // actividades de la organizacion que ya se realizaron
        $convocatorias = Convocatoria::where('organizacion_id', $coordinador->organizacion_id)
            ->whereIn('estado', ['publicada', 'finalizada'])
            ->where('fecha_actividad', '<=', now())
            ->orderBy('fecha_actividad', 'desc')
            ->get();

        $convocatoria = null;
        $postulaciones = [];
        $marcados = [];
        $horas = '';

        if ($request->filled('convocatoria_id')) {
            $convocatoria = $convocatorias->where('id', $request->convocatoria_id)->first();

            if (! $convocatoria) {
                return redirect()->route('coordinador.asistencias.index')
                    ->withErrors(['convocatoria_id' => 'La actividad elegida no esta disponible para registrar asistencia.']);
            }

            // solo los voluntarios aprobados pueden tener asistencia
            $postulaciones = Postulacion::with('voluntario.user', 'asistencia')
                ->where('convocatoria_id', $convocatoria->id)
                ->where('estado', 'aprobada')
                ->get();

            // datos guardados antes, para mostrar el formulario ya marcado
            $guardadas = Asistencia::whereIn('postulacion_id', $postulaciones->pluck('id'))->get();
            $marcados = $guardadas->where('asistio', true)->pluck('postulacion_id')->toArray();
            $horas = $guardadas->max('horas') ?: '';
        }

        return view('coordinador.asistencias.index', compact('convocatorias', 'convocatoria', 'postulaciones', 'marcados', 'horas'));
    }

    public function store(Request $request)
    {
        $coordinador = $this->coordinadorActual($request);

        $request->validate([
            'convocatoria_id' => 'required|exists:convocatorias,id',
            'horas' => 'required|integer|min:1|max:24',
            'asistentes' => 'nullable|array',
        ]);

        $convocatoria = Convocatoria::find($request->convocatoria_id);

        if ($convocatoria->organizacion_id != $coordinador->organizacion_id) {
            abort(403, 'Esta convocatoria no pertenece a tu organizacion.');
        }

        if ($convocatoria->estado != 'publicada' && $convocatoria->estado != 'finalizada') {
            return back()->withErrors(['convocatoria_id' => 'No se puede registrar asistencia de una convocatoria en '.$convocatoria->estado.'.']);
        }

        if ($convocatoria->fecha_actividad > now()) {
            return back()->withErrors(['convocatoria_id' => 'La actividad todavia no se realiza.']);
        }

        $postulaciones = $convocatoria->postulaciones()->where('estado', 'aprobada')->get();

        if ($postulaciones->count() == 0) {
            return back()->withErrors(['convocatoria_id' => 'La actividad no tiene voluntarios aprobados.']);
        }

        $asistentes = $request->input('asistentes', []);
        $total = 0;

        foreach ($postulaciones as $postulacion) {
            $asistio = in_array($postulacion->id, $asistentes);

            // si ya existe la asistencia la actualiza, si no la crea
            Asistencia::updateOrCreate(
                ['postulacion_id' => $postulacion->id],
                ['asistio' => $asistio, 'horas' => $asistio ? $request->horas : 0]
            );

            if ($asistio) {
                $total++;
            }
        }

        // al registrar la asistencia la actividad se da por terminada
        $convocatoria->update(['estado' => 'finalizada']);

        return redirect()->route('coordinador.asistencias.index', ['convocatoria_id' => $convocatoria->id])
            ->with('ok', 'Asistencia guardada: '.$total.' de '.$postulaciones->count().' voluntarios asistieron.');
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