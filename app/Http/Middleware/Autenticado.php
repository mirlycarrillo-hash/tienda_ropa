<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Autenticado
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('usuario_id')) {          // ← AGREGADO: si no hay sesión
            return redirect('/login');          // ← AGREGADO: redirige al login
        }

        return $next($request);
    }
}