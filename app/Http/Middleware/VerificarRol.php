<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        if ($request->user()->rol != $rol) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }
        // un coordinador desactivado, o de una organizacion desactivada, ya no puede entrar a su modulo
        if ($rol == 'coordinador') {
            $coordinador = $request->user()->coordinador;

            if ($coordinador && (! $coordinador->activo || ! $coordinador->organizacion->activo)) {
                abort(403, 'Tu cuenta de coordinador o tu organizacion esta desactivada.');
            }
        }
        return $next($request);
    }
}