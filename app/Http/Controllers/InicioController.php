<?php

namespace App\Http\Controllers;

use App\Models\Convocatoria;
use App\Models\Organizacion;

class InicioController extends Controller
{
    //Pagina de inicio publica con las convocatorias que reciben postulantes.
    public function index()
    {
        $convocatorias = Convocatoria::with('organizacion')
            ->where('estado', 'publicada')
            ->whereIn('organizacion_id', Organizacion::where('activo', true)->pluck('id'))
            ->whereDate('plazo_postulacion', '>=', today())
            ->orderBy('fecha_actividad')
            ->take(6)
            ->get();

        return view('welcome', compact('convocatorias'));
    }
}