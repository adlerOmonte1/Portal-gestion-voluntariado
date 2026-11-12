<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Habilidad;
use Illuminate\Http\Request;

class ConvocatoriaController extends Controller
{
    public function index(Request $request)
    {
        $coordinador = $request->user()->coordinador;
        if (! $coordinador) {
            abort(403, 'Tu usuario no esta asignado a una organizacion.');
        }
        // convocatorias de la organizacion del coordinador
        $convocatorias = Convocatoria::withCount('postulaciones')
            ->where('organizacion_id', $coordinador->organizacion_id)
            ->orderBy('fecha_actividad', 'desc')
            ->get();
        return view('coordinador.convocatorias.index', compact('coordinador', 'convocatorias'));
    }

    public function create()
    {
        $habilidades = Habilidad::orderBy('nombre')->get();
        return view('coordinador.convocatorias.create', compact('habilidades'));
    }

    public function store(Request $request)
    {
        $coordinador = $request->user()->coordinador;
        if (! $coordinador) {
            abort(403, 'Tu usuario no esta asignado a una organizacion.');
        }
        $request->validate([
            'actividad' => 'required|max:150',
            'descripcion' => 'required',
            'fecha_actividad' => 'required|date|after:today',
            'ubicacion' => 'required|max:200',
            'cupos' => 'required|integer|min:1',
            'plazo_postulacion' => 'required|date|after_or_equal:today|before:fecha_actividad',
            'perfil_requerido' => 'nullable|max:500',
            'estado' => 'required|in:borrador,publicada',
            'habilidades' => 'nullable|array',
            'habilidades.*' => 'exists:habilidades,id',
        ]);
        $convocatoria = Convocatoria::create([
            'organizacion_id' => $coordinador->organizacion_id,
            'coordinador_id' => $coordinador->id,
            'actividad' => $request->actividad,
            'descripcion' => $request->descripcion,
            'fecha_actividad' => $request->fecha_actividad,
            'ubicacion' => $request->ubicacion,
            'cupos' => $request->cupos,
            'plazo_postulacion' => $request->plazo_postulacion,
            'perfil_requerido' => $request->perfil_requerido,
            'estado' => $request->estado,
        ]);

        $convocatoria->habilidades()->attach($request->input('habilidades', []));

        return redirect()->route('coordinador.convocatorias.index')->with('ok', 'Convocatoria creada correctamente.');
    }
}