<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * Middleware que permite acceso solo a usuarios con role === 'admin'.
 * Si no es admin redirige al perfil con mensaje de error.
 */
class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        // Si no está autenticado o no tiene rol admin => redirigir al perfil
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('profile')->with('error', 'Acceso denegado: se requiere rol administrador.');
        }

        // Si es admin, continuar
        return $next($request);
    }
}