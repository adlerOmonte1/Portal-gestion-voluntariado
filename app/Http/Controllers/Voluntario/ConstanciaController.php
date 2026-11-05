<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;

class ConstanciaController extends Controller
{
    public function index()
    {
        $constancias = [
            ['codigo' => 'CONST-2026-0001', 'actividad' => 'Apoyo en comedor popular', 'organizacion' => 'ONG Manos Unidas', 'fecha' => '2026-10-10', 'horas' => 4],
            ['codigo' => 'CONST-2026-0002', 'actividad' => 'Campaña de vacunación', 'organizacion' => 'Cruz Roja Huánuco', 'fecha' => '2026-09-15', 'horas' => 6],
        ];

        return view('voluntario.constancias.index', compact('constancias'));
    }
}
