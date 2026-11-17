<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asistencia;
use App\Models\Voluntario;
use Illuminate\Http\Request;

class VoluntarioController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Voluntario::with('user', 'habilidades')->withCount('postulaciones')->orderBy('id', 'desc');

        // busca por nombre o correo del usuario
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->whereHas('user', function ($q) use ($buscar) {
                $q->where('name', 'like', '%'.$buscar.'%')
                    ->orWhere('email', 'like', '%'.$buscar.'%');
            });
        }

        $voluntarios = $consulta->get();

        // horas acumuladas de cada voluntario segun sus asistencias
        $horas = [];

        foreach ($voluntarios as $voluntario) {
            $postulacionIds = $voluntario->postulaciones()->pluck('id');
            $horas[$voluntario->id] = Asistencia::whereIn('postulacion_id', $postulacionIds)->where('asistio', true)->sum('horas');
        }

        return view('admin.voluntarios.index', compact('voluntarios', 'horas'));
    }
}