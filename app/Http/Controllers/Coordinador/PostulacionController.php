<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostulacionController extends Controller
{
    public function index()
    {
        $postulaciones = [
            ['id' => 1, 'voluntario' => 'Ana Gómez', 'correo' => 'ana@gmail.com', 'convocatoria' => 'Campaña de donación de sangre', 'fecha' => '2026-11-02', 'estado' => 'pendiente'],
            ['id' => 2, 'voluntario' => 'Luis Fernández', 'correo' => 'luis@gmail.com', 'convocatoria' => 'Campaña de donación de sangre', 'fecha' => '2026-11-03', 'estado' => 'aprobada'],
            ['id' => 3, 'voluntario' => 'Rosa Medina', 'correo' => 'rosa@gmail.com', 'convocatoria' => 'Limpieza del río Huallaga', 'fecha' => '2026-11-04', 'estado' => 'rechazada'],
        ];

        return view('coordinador.postulaciones.index', compact('postulaciones'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:aprobada,rechazada',
        ]);

        return redirect()->route('coordinador.postulaciones.index')->with('ok', 'Postulación ' . $request->estado . ' correctamente.');
    }
}
