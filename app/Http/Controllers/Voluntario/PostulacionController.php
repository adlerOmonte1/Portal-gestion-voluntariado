<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostulacionController extends Controller
{
    public function index()
    {
        $postulaciones = [
            ['id'=> 1,'convocatoria'=> 'Campaña de donación de sangre', 'organizacion'=> 'Cruz Roja Huánuco', 'fecha' => '2026-11-02', 'estado' => 'pendiente'],
            ['id'=> 2,'convocatoria' => 'Reforzamiento escolar', 'organizacion'=> 'ONG Manos Unidas', 'fecha' => '2026-10-28','estado' => 'aprobada'],
            ['id'=> 3,'convocatoria'=> 'Siembra de árboles', 'organizacion' => 'Fundación Amazonía Verde', 'fecha' => '2026-10-20', 'estado' => 'rechazada'],
        ];

        return view('voluntario.postulaciones.index', compact('postulaciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'convocatoria_id' => 'required|integer',
        ]);

        return redirect()->route('voluntario.postulaciones.index')->with('ok', 'Tu postulación fue enviada.');
    }
}
