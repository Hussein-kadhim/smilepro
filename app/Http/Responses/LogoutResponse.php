<?php

namespace App\Http\Responses;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;
use Symfony\Component\HttpFoundation\Response;

/**
 * Na het uitloggen gaat de gebruiker naar de homepage.
 * De homepage is een gewone Blade-pagina en geen Inertia-pagina. Daarom laden we
 * hem bij een Inertia-verzoek volledig opnieuw (Inertia::location). Anders toont
 * Inertia hem in een pop-upvenster en werkt de knop Inloggen daar niet.
 */
class LogoutResponse implements LogoutResponseContract
{
    /**
     * @param  Request  $request
     */
    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return response()->noContent();
        }

        if ($request->header('X-Inertia')) {
            return Inertia::location(route('home'));
        }

        return redirect()->route('home');
    }
}
