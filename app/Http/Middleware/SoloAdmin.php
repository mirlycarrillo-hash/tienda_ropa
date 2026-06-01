<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SoloAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('usuario_id') || session('usuario_rol') !== 'admin') {
            return redirect('/')->with('error', 'Acceso denegado.');
        }
        return $next($request);
    }
}