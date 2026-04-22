<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfCliente
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
if (auth()->check() && auth()->user()->hasAnyRole(['cliente', 'gerente'])) {
    // Si ya está logueado como cliente y entra al admin
        auth()->logout(); // lo deslogueas, opcional
        return redirect('/cliente/login'); // o la ruta pública segura
    }
        return $next($request);
    }
}
