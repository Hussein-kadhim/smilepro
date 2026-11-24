<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Laat alleen gebruikers met een van de opgegeven rollen door.
 * Gebruik in een route: ->middleware('rol:Patient') of ->middleware('rol:Tandarts,Praktijkmanager').
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$rollen): Response
    {
        $gebruiker = $request->user();

        if (! $gebruiker || ! $gebruiker->is_actief || ! in_array($gebruiker->rol, $rollen, true)) {
            abort(403, 'U heeft geen toegang tot deze pagina.');
        }

        return $next($request);
    }
}
