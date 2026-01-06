<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckClienteActivo
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->rol !== 'super_admin') {
            $cliente = auth()->user()->cliente;
            if (! $cliente || $cliente->estado !== 'activo') {
                return response()->json(['error' => 'Tu cuenta está suspendida o cancelada.'], 403);
            }
        }
        return $next($request);
    }
}
