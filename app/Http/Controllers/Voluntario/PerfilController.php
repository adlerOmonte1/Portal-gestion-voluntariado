<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Habilidad;
use App\Models\Interes;
use App\Models\Voluntario;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function edit(Request $request)
    {
        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);
        $habilidades = Habilidad::orderBy('nombre')->get();
        $intereses = Interes::orderBy('nombre')->get();
        // ids que el voluntario ya tiene marcados
        $misHabilidades = $voluntario->habilidades->pluck('id')->toArray();
        $misIntereses = $voluntario->intereses->pluck('id')->toArray();
        return view('voluntario.perfil.edit', compact('voluntario', 'habilidades', 'intereses', 'misHabilidades', 'misIntereses'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'telefono' => 'nullable|digits:9',
            'fecha_nacimiento' => 'nullable|date|before:today',
            'biografia' => 'nullable|max:500',
            'habilidades' => 'nullable|array',
            'habilidades.*' => 'exists:habilidades,id',
            'intereses' => 'nullable|array',
            'intereses.*' => 'exists:intereses,id',
        ]);

        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);

        $voluntario->update([
            'telefono' => $request->telefono,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'biografia' => $request->biografia,
        ]);

        // sync deja en la tabla pivote solo los ids marcados
        $voluntario->habilidades()->sync($request->input('habilidades', []));
        $voluntario->intereses()->sync($request->input('intereses', []));

        return redirect()->route('voluntario.perfil.edit')->with('ok', 'Perfil actualizado correctamente.');
    }
}