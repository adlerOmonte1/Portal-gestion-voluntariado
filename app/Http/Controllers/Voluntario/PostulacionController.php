<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use App\Models\Voluntario;
use Illuminate\Http\Request;

class PostulacionController extends Controller
{
    public function index(Request $request)
    {
        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);
        // postulaciones del voluntario con su convocatoria y organizacion
        $postulaciones = Postulacion::with('convocatoria.organizacion')
            ->where('voluntario_id', $voluntario->id)
            ->orderBy('fecha_postulacion', 'desc')
            ->get();

        return view('voluntario.postulaciones.index', compact('postulaciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'convocatoria_id' => 'required|exists:convocatorias,id',
        ], [
            'convocatoria_id.required' => 'Debes elegir una convocatoria.',
            'convocatoria_id.exists' => 'La convocatoria elegida no existe.',
        ]);

        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);
        $convocatoria = Convocatoria::find($request->convocatoria_id);

        // no se puede postular si no esta publicada, si ya paso el plazo o si su organizacion esta desactivada
        if ($convocatoria->estado != 'publicada' || $convocatoria->plazo_postulacion < today() || ! $convocatoria->organizacion->activo) {
            return back()->withErrors(['convocatoria_id' => 'Esta convocatoria ya no recibe postulantes.']);
        }

        $yaPostulo = Postulacion::where('voluntario_id', $voluntario->id)
            ->where('convocatoria_id', $convocatoria->id)
            ->exists();

        if ($yaPostulo) {
            return back()->withErrors(['convocatoria_id' => 'Ya postulaste a esta convocatoria.']);
        }

        // si los cupos ya estan cubiertos con aprobados no se aceptan mas postulantes
        $aprobados = $convocatoria->postulaciones()->where('estado', 'aprobada')->count();

        if ($aprobados >= $convocatoria->cupos) {
            return back()->withErrors(['convocatoria_id' => 'Ya no quedan cupos en esta convocatoria.']);
        }

        Postulacion::create([
            'voluntario_id' => $voluntario->id,
            'convocatoria_id' => $convocatoria->id,
            'estado' => 'pendiente',
            'fecha_postulacion' => now(),
        ]);

        return redirect()->route('voluntario.postulaciones.index')
            ->with('ok', 'Postulaste correctamente a: '.$convocatoria->actividad);
    }

    public function destroy(Request $request, $id)
    {
        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);
        $postulacion = Postulacion::findOrFail($id);

        if ($postulacion->voluntario_id != $voluntario->id) {
            abort(403, 'Esta postulacion no te pertenece.');
        }

        // solo se cancela si el coordinador todavia no la evaluo
        if ($postulacion->estado != 'pendiente') {
            return back()->withErrors(['postulacion' => 'Solo puedes cancelar postulaciones pendientes.']);
        }

        $actividad = $postulacion->convocatoria->actividad;
        $postulacion->delete();

        return redirect()->route('voluntario.postulaciones.index')
            ->with('ok', 'Cancelaste tu postulacion a: '.$actividad);
    }
}