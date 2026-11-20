<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckVendedor
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Se o usuário não estiver logado OU não for vendedor, bloqueia com erro 403
        if (!Auth::check() || Auth::user()->tipo !== 'vendedor') {
            abort(403, 'Acesso negado. Apenas vendedores podem realizar esta ação.');
        }

        return $next($request);
    }
}