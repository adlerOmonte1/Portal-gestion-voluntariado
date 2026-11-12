<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Asistencia;
use App\Models\Constancia;
use App\Models\Postulacion;
use App\Models\Voluntario;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ConstanciaController extends Controller
{
    public function index(Request $request)
    {
        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);

        // ids de las postulaciones del voluntario
        $postulacionIds = Postulacion::where('voluntario_id', $voluntario->id)->pluck('id');

        // actividades donde el coordinador marco que si asistio
        $asistencias = Asistencia::with('postulacion.convocatoria.organizacion', 'constancia')
            ->whereIn('postulacion_id', $postulacionIds)
            ->where('asistio', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalHoras = $asistencias->sum('horas');

        return view('voluntario.constancias.index', compact('asistencias', 'totalHoras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asistencia_id' => 'required|exists:asistencias,id',
        ]);

        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);
        $asistencia = Asistencia::find($request->asistencia_id);

        if ($asistencia->postulacion->voluntario_id != $voluntario->id) {
            abort(403, 'Esta asistencia no te pertenece.');
        }

        if (! $asistencia->asistio) {
            return back()->withErrors(['asistencia_id' => 'Solo se emite constancia si asististe a la actividad.']);
        }

        // si ya tiene constancia se muestra la misma
        if ($asistencia->constancia) {
            return redirect()->route('voluntario.constancias.show', $asistencia->constancia);
        }

        // codigo al azar que no se repita
        do {
            $codigo = 'VOL-'.strtoupper(Str::random(8));
        } while (Constancia::where('codigo', $codigo)->exists());

        $constancia = Constancia::create([
            'asistencia_id' => $asistencia->id,
            'codigo' => $codigo,
            'horas' => $asistencia->horas,
            'fecha_emision' => today(),
        ]);

        return redirect()->route('voluntario.constancias.show', $constancia);
    }

    public function show(Request $request, Constancia $constancia)
    {
        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);

        if ($constancia->asistencia->postulacion->voluntario_id != $voluntario->id) {
            abort(403, 'Esta constancia no te pertenece.');
        }

        return view('voluntario.constancias.show', compact('constancia'));
    }
}