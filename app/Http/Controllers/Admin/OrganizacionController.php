<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrganizacionController extends Controller
{
    public function index()
    {
        $organizaciones = [
            ['id' => 1, 'nombre' => 'Cruz Roja Huánuco', 'ruc' => '20123456789', 'correo' => 'contacto@cruzroja.org.pe', 'activo' => true],
            ['id' => 2, 'nombre' => 'ONG Manos Unidas', 'ruc' => '20987654321', 'correo' => 'info@manosunidas.org', 'activo' => true],
            ['id' => 3, 'nombre' => 'Fundación Amazonía Verde', 'ruc' => '20456789123', 'correo' => 'hola@amazoniaverde.org', 'activo' => false],
        ];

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
            'ruc' => 'required|digits:11',
            'correo_contacto' => 'required|email|max:150',
            'descripcion' => 'nullable|max:500',
        ]);

        return redirect()->route('admin.organizaciones.index')->with('ok', 'Organización registrada correctamente.');
    }
}
