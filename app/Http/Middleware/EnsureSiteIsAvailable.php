<?php

namespace App\Http\Middleware;

use App\Models\SiteMaintenance;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSiteIsAvailable
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('manutencao')) {
            return $next($request);
        }

        if (! SiteMaintenance::isActive()) {
            return $next($request);
        }

        // Painel e autenticação continuam acessíveis para gerenciar a manutenção.
        if (
            $request->is(
                'dashboard*',
                'conteudo*',
                'usuarios*',
                'processos*',
                'settings*',
                'login*',
                'logout',
                'register*',
                'password*',
                'email*',
                'user*',
                'two-factor*',
                'passkeys*',
                'up',
            )
        ) {
            return $next($request);
        }

        return redirect()->route('manutencao');
    }
}
