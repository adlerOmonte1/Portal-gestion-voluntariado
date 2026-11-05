<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        $convocatorias = [
            ['id' => 1,'actividad' =>'Campaña de donación de sangre'],
            ['id' => 2,'actividad' =>'Limpieza del río Huallaga'],
        ];

        $voluntarios = [
            ['id'=> 1,'nombre' =>'Luis Fernández', 'dni' => '71234567', 'correo' => 'luis@gmail.com'],
            ['id'=> 2,'nombre' =>'Ana Gómez', 'dni' => '72345678', 'correo' => 'ana@gmail.com'],
            ['id'=> 3,'nombre' =>'Pedro Salazar', 'dni' => '73456789','correo' => 'pedro@gmail.com'],
        ];

        return view('coordinador.asistencias.index', compact('convocatorias', 'voluntarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'convocatoria_id' => 'required',
            'asistentes' => 'required|array',
        ]);

        return redirect()->route('coordinador.asistencias.index')->with('ok', 'Asistencia registrada correctamente.');
    }
}
