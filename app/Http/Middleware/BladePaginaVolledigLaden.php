<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * De Blade-pagina's (dashboard, agenda, planning, ...) zijn geen Inertia-pagina's.
 * Als een React-pagina zo'n pagina via Inertia opvraagt (bijvoorbeeld na inloggen
 * de redirect naar /dashboard), toont Inertia de HTML in een foutvenster (iframe).
 * Deze middleware laat de browser de pagina dan gewoon volledig laden.
 */
class BladePaginaVolledigLaden
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $isInertiaVerzoek = $request->header('X-Inertia') !== null;
        $isInertiaAntwoord = $response->headers->has('X-Inertia');
        $isHtml = str_contains((string) $response->headers->get('Content-Type'), 'text/html');

        if ($isInertiaVerzoek && ! $isInertiaAntwoord && $isHtml
            && $request->isMethod('GET') && $response->getStatusCode() === 200) {
            return Inertia::location($request->fullUrl());
        }

        return $response;
    }
}
