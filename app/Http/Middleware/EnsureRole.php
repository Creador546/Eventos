<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        abort_unless(in_array((string) $request->user()?->id_rol, $roles, true), 403);

        return $next($request);
    }
}
