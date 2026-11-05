<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function edit()
    {
        $habilidades = ['Primeros auxilios', 'Enseñanza', 'Cocina', 'Logística', 'Comunicación'];
        $intereses = ['Salud', 'Educación', 'Medio ambiente', 'Animales', 'Adultos mayores'];

        return view('voluntario.perfil.edit', compact('habilidades', 'intereses'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'telefono' => 'nullable|max:20',
            'fecha_nacimiento' => 'nullable|date|before:today',
            'biografia' => 'nullable|max:500',
            'habilidades' => 'nullable|array',
            'intereses' => 'nullable|array',
        ]);

        return redirect()->route('voluntario.perfil.edit')->with('ok', 'Perfil actualizado correctamente.');
    }
}
