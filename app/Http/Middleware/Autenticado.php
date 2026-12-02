<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Autenticado
{
    /**
     * Impede o acesso às rotas da aplicação se o usuário não estiver logado na sessão.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('usuario_logado')) {
            return redirect()
                ->route('login')
                ->with('status', 'Faça login com seu e-mail institucional para acessar o UniCaronas.');
        }

        return $next($request);
    }
}
