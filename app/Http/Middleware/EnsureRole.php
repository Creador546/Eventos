<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $usuario = $request->user();

        foreach ($roles as $rol) {
            [$nombre, $idAnterior] = array_pad(explode('|', $rol, 2), 2, null);

            if ($usuario?->tieneRol($nombre, $idAnterior !== null ? (int) $idAnterior : null)) {
                return $next($request);
            }
        }

        abort(403);
    }
}
