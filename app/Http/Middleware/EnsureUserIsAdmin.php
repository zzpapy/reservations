<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    // Un middleware s'exécute AVANT le contrôleur : il laisse passer la requête ($next)
    // ou la bloque. Ici : seuls les utilisateurs connectés avec is_admin = true passent.
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_admin) {
            abort(403);
        }

        return $next($request);
    }
}
