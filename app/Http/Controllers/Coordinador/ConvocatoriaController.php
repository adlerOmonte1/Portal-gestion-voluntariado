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
        $coordinador = $this->coordinadorActual($request);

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
        $coordinador = $this->coordinadorActual($request);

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

    public function edit(Request $request, Convocatoria $convocatoria)
    {
        $coordinador = $this->coordinadorActual($request);
        $this->verificarOrganizacion($coordinador, $convocatoria);

        if ($convocatoria->estado == 'cancelada' || $convocatoria->estado == 'finalizada') {
            return redirect()->route('coordinador.convocatorias.index')
                ->withErrors(['estado' => 'No se puede editar una convocatoria cancelada o finalizada.']);
        }

        $habilidades = Habilidad::orderBy('nombre')->get();
        $seleccionadas = $convocatoria->habilidades->pluck('id')->toArray();

        return view('coordinador.convocatorias.edit', compact('convocatoria', 'habilidades', 'seleccionadas'));
    }

    public function update(Request $request, Convocatoria $convocatoria)
    {
        $coordinador = $this->coordinadorActual($request);
        $this->verificarOrganizacion($coordinador, $convocatoria);

        if ($convocatoria->estado == 'cancelada' || $convocatoria->estado == 'finalizada') {
            return redirect()->route('coordinador.convocatorias.index')
                ->withErrors(['estado' => 'No se puede editar una convocatoria cancelada o finalizada.']);
        }

        // los cupos no pueden ser menos que los voluntarios ya aprobados
        $aprobados = $convocatoria->postulaciones()->where('estado', 'aprobada')->count();

        $request->validate([
            'actividad' => 'required|max:150',
            'descripcion' => 'required',
            'fecha_actividad' => 'required|date|after:today',
            'ubicacion' => 'required|max:200',
            'cupos' => 'required|integer|min:'.max(1, $aprobados),
            'plazo_postulacion' => 'required|date|after_or_equal:today|before:fecha_actividad',
            'perfil_requerido' => 'nullable|max:500',
            'habilidades' => 'nullable|array',
            'habilidades.*' => 'exists:habilidades,id',
        ]);

        $convocatoria->update([
            'actividad' => $request->actividad,
            'descripcion' => $request->descripcion,
            'fecha_actividad' => $request->fecha_actividad,
            'ubicacion' => $request->ubicacion,
            'cupos' => $request->cupos,
            'plazo_postulacion' => $request->plazo_postulacion,
            'perfil_requerido' => $request->perfil_requerido,
        ]);

        $convocatoria->habilidades()->sync($request->input('habilidades', []));

        return redirect()->route('coordinador.convocatorias.index')->with('ok', 'Convocatoria actualizada correctamente.');
    }

    public function cambiarEstado(Request $request, Convocatoria $convocatoria)
    {
        $coordinador = $this->coordinadorActual($request);
        $this->verificarOrganizacion($coordinador, $convocatoria);

        $request->validate([
            'estado' => 'required|in:publicada,cancelada',
        ]);

        // solo se publica un borrador y solo se cancela una publicada
        if ($request->estado == 'publicada' && $convocatoria->estado != 'borrador') {
            return back()->withErrors(['estado' => 'Solo se puede publicar una convocatoria en borrador.']);
        }

        if ($request->estado == 'cancelada' && $convocatoria->estado != 'publicada') {
            return back()->withErrors(['estado' => 'Solo se puede cancelar una convocatoria publicada.']);
        }

        if ($request->estado == 'publicada' && $convocatoria->plazo_postulacion < today()) {
            return back()->withErrors(['estado' => 'El plazo de postulacion ya paso. Editalo antes de publicar.']);
        }

        $convocatoria->update(['estado' => $request->estado]);

        return redirect()->route('coordinador.convocatorias.index')
            ->with('ok', 'La convocatoria "'.$convocatoria->actividad.'" ahora esta '.$request->estado.'.');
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

    // evita que un coordinador modifique convocatorias de otra organizacion
    private function verificarOrganizacion($coordinador, $convocatoria)
    {
        if ($convocatoria->organizacion_id != $coordinador->organizacion_id) {
            abort(403, 'Esta convocatoria no pertenece a tu organizacion.');
        }
    }
}