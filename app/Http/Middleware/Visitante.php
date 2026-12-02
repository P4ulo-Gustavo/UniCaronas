<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Visitante
{
    /**
     * Redireciona usuários já autenticados para a tela inicial ao tentar acessar login ou cadastro.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->has('usuario_logado')) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
