<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('home')->with('error', 'Debes iniciar sesión para continuar.');
        }

        $user->loadMissing('roles');

        if (! $user->hasRole($role)) {
            $message = $role === 'Administrador'
                ? 'Acceso exclusivo para Administradores.'
                : "Inicia sesión como {$role} para continuar.";

            if ($request->expectsJson()) {
                abort(403, $message);
            }

            return redirect()->route('home')->with('error', $message);
        }

        return $next($request);
    }
}
