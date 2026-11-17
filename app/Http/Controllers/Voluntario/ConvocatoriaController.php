<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Organizacion;
use App\Models\Postulacion;
use App\Models\Voluntario;
use Illuminate\Http\Request;

class ConvocatoriaController extends Controller
{
    public function index(Request $request)
    {
        // solo convocatorias publicadas, con plazo vigente y de organizaciones activas
        $consulta = Convocatoria::with('organizacion', 'habilidades')
            ->where('estado', 'publicada')
            ->whereIn('organizacion_id', Organizacion::where('activo', true)->pluck('id'))
            ->whereDate('plazo_postulacion', '>=', now()->toDateString())
            ->orderBy('fecha_actividad');

        if ($request->filled('organizacion_id')) {
            $consulta->where('organizacion_id', $request->organizacion_id);
        }

        if ($request->filled('ubicacion')) {
            $consulta->where('ubicacion', 'like', '%'.$request->ubicacion.'%');
        }

        $convocatorias = $consulta->get();

        $organizaciones = Organizacion::where('activo', true)->orderBy('nombre')->get();

        // ids de las convocatorias a las que el voluntario ya postulo
        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);
        $postuladas = Postulacion::where('voluntario_id', $voluntario->id)->pluck('convocatoria_id')->toArray();

        return view('voluntario.convocatorias.index', compact('convocatorias', 'organizaciones', 'postuladas'));
    }

    public function show(Request $request, Convocatoria $convocatoria)
    {
        // solo se puede ver si todavia recibe postulantes
        if ($convocatoria->estado != 'publicada' || $convocatoria->plazo_postulacion < today() || ! $convocatoria->organizacion->activo) {
            return redirect()->route('voluntario.convocatorias.index')
                ->withErrors(['convocatoria_id' => 'La convocatoria ya no esta disponible.']);
        }

        $convocatoria->load('organizacion', 'habilidades');

        // cupos que quedan descontando a los voluntarios aprobados
        $aprobados = $convocatoria->postulaciones()->where('estado', 'aprobada')->count();
        $cuposLibres = $convocatoria->cupos - $aprobados;

        // postulacion del voluntario a esta convocatoria, si existe
        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);
        $postulacion = Postulacion::where('voluntario_id', $voluntario->id)
            ->where('convocatoria_id', $convocatoria->id)
            ->first();

        // habilidades que pide la convocatoria y que el voluntario tiene
        $misHabilidades = $voluntario->habilidades->pluck('id')->toArray();

        return view('voluntario.convocatorias.show', compact('convocatoria', 'cuposLibres', 'postulacion', 'misHabilidades'));
    }
}