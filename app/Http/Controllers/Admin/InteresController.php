<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Interes;
use Illuminate\Http\Request;

class InteresController extends Controller
{
    public function index()
    {
        // cuantos voluntarios tienen cada interes, para saber si se puede eliminar
        $intereses = Interes::withCount('voluntarios')->orderBy('nombre')->get();

        return view('admin.intereses.index', compact('intereses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100|unique:intereses,nombre',
        ]);

        Interes::create(['nombre' => $request->nombre]);

        return redirect()->route('admin.intereses.index')->with('ok', 'Interes registrado correctamente.');
    }

    public function edit($id)
    {
        $interes = Interes::findOrFail($id);

        return view('admin.intereses.edit', compact('interes'));
    }

    public function update(Request $request, $id)
    {
        $interes = Interes::findOrFail($id);

        $request->validate([
            'nombre' => 'required|max:100|unique:intereses,nombre,'.$interes->id, // ignora su propio nombre
        ]);

        $interes->update(['nombre' => $request->nombre]);

        return redirect()->route('admin.intereses.index')->with('ok', 'Interes actualizado correctamente.');
    }

    public function destroy($id)
    {
        $interes = Interes::withCount('voluntarios')->findOrFail($id);

        // no se elimina si algun voluntario lo tiene en su perfil
        if ($interes->voluntarios_count > 0) {
            return back()->withErrors(['nombre' => 'No se puede eliminar "'.$interes->nombre.'" porque esta en uso.']);
        }

        $interes->delete();

        return redirect()->route('admin.intereses.index')->with('ok', 'Interes eliminado correctamente.');
    }
}