<?php

namespace App\Http\Middleware;

use Closure;

/**
 * Deja pasar solo a quien inició sesión. Se aplica a todas las rutas de la aplicación
 * menos el login, para que también queden protegidas las altas, cambios y bajas.
 */
class RequiereLogin
{
    public function handle($request, Closure $next)
    {
        if (!session('logueado')) {
            if ($request->expectsJson()) {
                abort(401);
            }

            return redirect('/login');
        }

        return $next($request);
    }
}
