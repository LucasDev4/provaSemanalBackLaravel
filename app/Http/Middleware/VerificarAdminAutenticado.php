<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarAdminAutenticado
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->get("admin_autenticado")) {
            return redirect()->route("admin.login")
                ->with("erro", "Você precisa de acesso!");
        }

        return $next($request);
    }
}
