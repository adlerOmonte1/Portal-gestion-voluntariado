<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Habilidad;
use Illuminate\Http\Request;

class HabilidadController extends Controller
{
    public function index()
    {
        // cuantas veces se usa cada habilidad, para saber si se puede eliminar
        $habilidades = Habilidad::withCount('voluntarios', 'convocatorias')->orderBy('nombre')->get();

        return view('admin.habilidades.index', compact('habilidades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100|unique:habilidades,nombre',
        ]);

        Habilidad::create(['nombre' => $request->nombre]);

        return redirect()->route('admin.habilidades.index')->with('ok', 'Habilidad registrada correctamente.');
    }

    public function edit($id)
    {
        $habilidad = Habilidad::findOrFail($id);

        return view('admin.habilidades.edit', compact('habilidad'));
    }

    public function update(Request $request, $id)
    {
        $habilidad = Habilidad::findOrFail($id);

        $request->validate([
            'nombre' => 'required|max:100|unique:habilidades,nombre,'.$habilidad->id, // ignora su propio nombre
        ]);

        $habilidad->update(['nombre' => $request->nombre]);

        return redirect()->route('admin.habilidades.index')->with('ok', 'Habilidad actualizada correctamente.');
    }

    public function destroy($id)
    {
        $habilidad = Habilidad::withCount('voluntarios', 'convocatorias')->findOrFail($id);

        // no se elimina si algun voluntario o convocatoria la esta usando
        if ($habilidad->voluntarios_count > 0 || $habilidad->convocatorias_count > 0) {
            return back()->withErrors(['nombre' => 'No se puede eliminar "'.$habilidad->nombre.'" porque esta en uso.']);
        }

        $habilidad->delete();

        return redirect()->route('admin.habilidades.index')->with('ok', 'Habilidad eliminada correctamente.');
    }
}