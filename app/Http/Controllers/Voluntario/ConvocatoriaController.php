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
        // solo convocatorias publicadas y con plazo vigente
        $consulta = Convocatoria::with('organizacion', 'habilidades')
            ->where('estado', 'publicada')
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
}