<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coordinador;
use App\Models\Organizacion;
use App\Models\User;
use Illuminate\Http\Request;

class CoordinadorController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Coordinador::with('user', 'organizacion')->orderBy('id', 'desc');

        // busca por nombre o correo del usuario
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->whereHas('user', function ($q) use ($buscar) {
                $q->where('name', 'like', '%'.$buscar.'%')
                    ->orWhere('email', 'like', '%'.$buscar.'%');
            });
        }

        if ($request->filled('organizacion_id')) {
            $consulta->where('organizacion_id', $request->organizacion_id);
        }

        $coordinadores = $consulta->get();
        $organizaciones = Organizacion::orderBy('nombre')->get();

        return view('admin.coordinadores.index', compact('coordinadores', 'organizaciones'));
    }

    public function create()
    {
        // solo se asignan organizaciones activas
        $organizaciones = Organizacion::where('activo', true)->orderBy('nombre')->get();

        return view('admin.coordinadores.create', compact('organizaciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'organizacion_id' => 'required|exists:organizaciones,id',
            'telefono' => 'nullable|digits:9',
            'cargo' => 'nullable|max:100',
        ]);

        // el usuario se crea con rol coordinador y correo ya verificado
        $usuario = new User;
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->password = $request->password;
        $usuario->rol = 'coordinador';
        $usuario->email_verified_at = now();
        $usuario->save();

        Coordinador::create([
            'user_id' => $usuario->id,
            'organizacion_id' => $request->organizacion_id,
            'telefono' => $request->telefono,
            'cargo' => $request->cargo,
            'activo' => true,
        ]);

        return redirect()->route('admin.coordinadores.index')->with('ok', 'Coordinador registrado correctamente.');
    }

    public function edit($id)
    {
        $coordinador = Coordinador::with('user')->findOrFail($id);
        $organizaciones = Organizacion::where('activo', true)
            ->orWhere('id', $coordinador->organizacion_id)
            ->orderBy('nombre')
            ->get();

        return view('admin.coordinadores.edit', compact('coordinador', 'organizaciones'));
    }

    public function update(Request $request, $id)
    {
        $coordinador = Coordinador::with('user')->findOrFail($id);

        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$coordinador->user_id, // ignora su propio correo
            'password' => 'nullable|min:8|confirmed',
            'organizacion_id' => 'required|exists:organizaciones,id',
            'telefono' => 'nullable|digits:9',
            'cargo' => 'nullable|max:100',
        ]);

        $usuario = $coordinador->user;
        $usuario->name = $request->name;
        $usuario->email = $request->email;

        // la contrasena solo cambia si se escribe una nueva
        if ($request->filled('password')) {
            $usuario->password = $request->password;
        }

        $usuario->save();

        $coordinador->update([
            'organizacion_id' => $request->organizacion_id,
            'telefono' => $request->telefono,
            'cargo' => $request->cargo,
        ]);

        return redirect()->route('admin.coordinadores.index')->with('ok', 'Coordinador actualizado correctamente.');
    }

    public function cambiarEstado($id)
    {
        $coordinador = Coordinador::with('user')->findOrFail($id);

        $coordinador->update(['activo' => ! $coordinador->activo]);

        $texto = $coordinador->activo ? 'activado' : 'desactivado';

        return back()->with('ok', 'El coordinador '.$coordinador->user->name.' fue '.$texto.'.');
    }
}