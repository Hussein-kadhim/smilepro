<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\PasswordUpdateRequest;
use App\Http\Requests\Settings\TwoFactorAuthenticationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Beveiligingsinstellingen: wachtwoord, 2FA en passkeys.
 */
class SecurityController extends Controller
{
    /**
     * Toon de beveiligingspagina met beschikbare Fortify-features.
     */
    public function edit(TwoFactorAuthenticationRequest $request): View
    {
        return view('settings.security');
    }

    /**
     * Werk het wachtwoord van de ingelogde gebruiker bij.
     */
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->password,
        ]);

        return back()->with('status', 'password-updated');
    }
}
