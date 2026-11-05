<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConvocatoriaController extends Controller
{
    public function index()
    {
        $convocatorias = [
            ['id' => 1, 'actividad' => 'Campaña de donación de sangre', 'fecha' => '2026-11-20 08:00', 'ubicacion' => 'Plaza de Armas, Huánuco', 'cupos' => 20, 'plazo' => '2026-11-15', 'estado' => 'publicada'],
            ['id' => 2, 'actividad' => 'Limpieza del río Huallaga', 'fecha' => '2026-11-28 07:00', 'ubicacion' => 'Malecón Huallaga', 'cupos' => 30, 'plazo' => '2026-11-24', 'estado' => 'borrador'],
            ['id' => 3, 'actividad' => 'Apoyo en comedor popular', 'fecha' => '2026-10-10 12:00', 'ubicacion' => 'Amarilis', 'cupos' => 10, 'plazo' => '2026-10-05', 'estado' => 'finalizada'],
        ];

        return view('coordinador.convocatorias.index', compact('convocatorias'));
    }

    public function create()
    {
        $habilidades = ['Primeros auxilios', 'Enseñanza', 'Cocina', 'Logística', 'Comunicación'];

        return view('coordinador.convocatorias.create', compact('habilidades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'actividad' => 'required|max:150',
            'descripcion' => 'required',
            'fecha_actividad' => 'required|date',
            'ubicacion' => 'required|max:200',
            'cupos' => 'required|integer|min:1',
            'plazo_postulacion' => 'required|date|before:fecha_actividad',
            'perfil_requerido' => 'nullable',
            'habilidades' => 'nullable|array',
        ]);

        return redirect()->route('coordinador.convocatorias.index')->with('ok', 'Convocatoria creada correctamente.');
    }
}
