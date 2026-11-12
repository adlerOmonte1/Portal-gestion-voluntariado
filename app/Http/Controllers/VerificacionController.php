<?php

namespace App\Http\Controllers;

use App\Models\Constancia;
use Illuminate\Http\Request;

class VerificacionController extends Controller
{
    public function index(Request $request)
    {
        $constancia = null;
        $buscado = false;

        if ($request->filled('codigo')) {
            $request->validate([
                'codigo' => 'max:20',
            ]);

            $buscado = true;

            $constancia = Constancia::with('asistencia.postulacion.voluntario.user', 'asistencia.postulacion.convocatoria.organizacion')
                ->where('codigo', strtoupper(trim($request->codigo)))
                ->first();
        }

        return view('verificar', compact('constancia', 'buscado'));
    }
}