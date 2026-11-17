<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organizacion;
use Illuminate\Http\Request;

class OrganizacionController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Organizacion::withCount('coordinadores', 'convocatorias')->orderBy('nombre');

        // busca por nombre o por RUC
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', '%'.$buscar.'%')
                    ->orWhere('ruc', 'like', '%'.$buscar.'%');
            });
        }

        if ($request->filled('estado')) {
            $consulta->where('activo', $request->estado == 'activo');
        }

        $organizaciones = $consulta->get();

        return view('admin.organizaciones.index', compact('organizaciones'));
    }

    public function create()
    {
        return view('admin.organizaciones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:150',
            'ruc' => 'required|digits:11|unique:organizaciones,ruc',
            'correo_contacto' => 'required|email|max:150',
            'descripcion' => 'nullable|max:500',
        ]);

        Organizacion::create([
            'nombre' => $request->nombre,
            'ruc' => $request->ruc,
            'correo_contacto' => $request->correo_contacto,
            'descripcion' => $request->descripcion,
            'activo' => true,
        ]);

        return redirect()->route('admin.organizaciones.index')->with('ok', 'Organizacion registrada correctamente.');
    }

    public function edit($id)
    {
        $organizacion = Organizacion::findOrFail($id);

        return view('admin.organizaciones.edit', compact('organizacion'));
    }

    public function update(Request $request, $id)
    {
        $organizacion = Organizacion::findOrFail($id);

        $request->validate([
            'nombre' => 'required|max:150',
            'ruc' => 'required|digits:11|unique:organizaciones,ruc,'.$organizacion->id, // ignora su propio RUC
            'correo_contacto' => 'required|email|max:150',
            'descripcion' => 'nullable|max:500',
        ]);

        $organizacion->update([
            'nombre' => $request->nombre,
            'ruc' => $request->ruc,
            'correo_contacto' => $request->correo_contacto,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('admin.organizaciones.index')->with('ok', 'Organizacion actualizada correctamente.');
    }

    public function cambiarEstado($id)
    {
        $organizacion = Organizacion::findOrFail($id);

        $organizacion->update(['activo' => ! $organizacion->activo]);

        $texto = $organizacion->activo ? 'activada' : 'desactivada';

        return back()->with('ok', 'La organizacion "'.$organizacion->nombre.'" fue '.$texto.'.');
    }
}