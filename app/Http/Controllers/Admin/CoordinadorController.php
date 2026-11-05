<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CoordinadorController extends Controller
{
    public function index()
    {
        $coordinadores = [
            ['id'=> 1,'nombre'=>'María López', 'correo' => 'maria@cruzroja.org.pe', 'organizacion' => 'Cruz Roja Huánuco', 'cargo' => 'Jefa de voluntariado', 'activo' => true],
            ['id'=> 2,'nombre'=>'Carlos Ramírez', 'correo' => 'carlos@manosunidas.org', 'organizacion' => 'ONG Manos Unidas', 'cargo' => 'Coordinador de campo', 'activo' => true],
            ['id'=> 3,'nombre'=>'Lucía Torres', 'correo' => 'lucia@amazoniaverde.org', 'organizacion' => 'Fundación Amazonía Verde', 'cargo' => 'Coordinadora', 'activo' => false],
        ];

        return view('admin.coordinadores.index', compact('coordinadores'));
    }

    public function create()
    {
        $organizaciones = [
            ['id' => 1, 'nombre' => 'Cruz Roja Huánuco'],
            ['id' => 2, 'nombre' => 'ONG Manos Unidas'],
            ['id' => 3, 'nombre' => 'Fundación Amazonía Verde'],
        ];

        return view('admin.coordinadores.create', compact('organizaciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|min:8|confirmed',
            'organizacion_id' => 'required',
            'telefono' => 'nullable|digits:9',
            'cargo' => 'nullable|max:100',
        ]);

        return redirect()->route('admin.coordinadores.index')->with('ok', 'Coordinador registrado correctamente.');
    }
}
