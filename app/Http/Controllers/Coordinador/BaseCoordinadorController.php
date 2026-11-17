<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Coordinador;
use Illuminate\Http\Request;

// metodos que usan todos los controladores del modulo coordinador
class BaseCoordinadorController extends Controller
{
    //Devuelve el coordinador del usuario que inicio sesion.
    protected function coordinadorActual(Request $request): Coordinador
    {
        $coordinador = $request->user()->coordinador;

        if (! $coordinador) {
            abort(403, 'Tu usuario no esta asignado a una organizacion.');
        }
        return $coordinador;
    }
    protected function verificarOrganizacion(Coordinador $coordinador, Convocatoria $convocatoria): void
    {
        if ($convocatoria->organizacion_id != $coordinador->organizacion_id) {
            abort(403, 'Esta convocatoria no pertenece a tu organizacion.');
        }
    }
}