<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConvocatoriaController extends Controller
{
    public function index(Request $request)
    {
        $convocatorias = [
            ['id' => 1,'actividad'=> 'Campaña de donación de sangre', 'organizacion' => 'Cruz Roja Huánuco', 'fecha' => '2026-11-20', 'ubicacion' => 'Huánuco', 'habilidades' => 'Primeros auxilios', 'cupos' => 20],
            ['id' => 2,'actividad'=> 'Limpieza del río Huallaga', 'organizacion' => 'ONG Manos Unidas', 'fecha' => '2026-11-28', 'ubicacion' => 'Huánuco', 'habilidades' => 'Logística', 'cupos' => 30],
            ['id' => 3,'actividad'=> 'Reforzamiento escolar', 'organizacion' => 'ONG Manos Unidas', 'fecha' => '2026-12-05', 'ubicacion' => 'Amarilis', 'habilidades' => 'Enseñanza', 'cupos' => 15],
            ['id' => 4,'actividad'=> 'Siembra de árboles', 'organizacion' => 'Fundación Amazonía Verde', 'fecha' => '2026-12-12', 'ubicacion' => 'Pillco Marca', 'habilidades' => 'Logística', 'cupos' => 25],
        ];

        $organizaciones = ['Cruz Roja Huánuco', 'ONG Manos Unidas', 'Fundación Amazonía Verde'];

        // filtros sobre el arreglo de ejemplo
        if ($request->filled('organizacion')) {
            $convocatorias = array_filter($convocatorias, fn ($c) => $c['organizacion'] == $request->organizacion);
        }

        if ($request->filled('ubicacion')) {
            $convocatorias = array_filter($convocatorias, fn ($c) => stripos($c['ubicacion'], $request->ubicacion) !== false);
        }

        return view('voluntario.convocatorias.index', compact('convocatorias', 'organizaciones'));
    }
}
