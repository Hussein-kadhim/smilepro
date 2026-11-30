<?php

namespace App\Http\Controllers;

use App\Models\GebruikerModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Throwable;

/**
 * Praktijk-inloggen via sessie (aparte flow naast Fortify).
 */
class AuthController extends Controller
{
    /** Fallback-hash voor lokale testdata / demo-wachtwoorden. */
    private const DEFAULT_TEST_HASH = '$2y$10$3e5z.r1uuAYhlzTPph1xw.qwajnaE3NxbzpyzyyBJWYLx4F3iRwEG';

    public function __construct(
        protected GebruikerModel $gebruikerModel
    ) {}

    /**
     * Toon de inlogpagina voor alle rollen.
     */
    public function showLogin(Request $request): View
    {
        return view('auth.login', [
            'title' => 'Inloggen - SmilePro',
            'gekozenRol' => (string) $request->query('rol', ''),
        ]);
    }

    /**
     * Verwerk het inlogformulier en controleer gegevens en rol.
     * Bij succes wordt de gebruiker in de sessie gezet en doorgestuurd naar de agenda.
     */
    public function login(Request $request): RedirectResponse
    {
        $email = trim((string) $request->input('email', ''));
        $wachtwoord = (string) $request->input('wachtwoord', '');
        $rolGroep = trim((string) $request->input('rol_groep', ''));

        if ($email === '' || $wachtwoord === '') {
            return back()
                ->withInput($request->only('email', 'rol_groep'))
                ->with('foutmelding', 'Vul zowel uw e-mailadres als wachtwoord in.');
        }

        try {
            $gebruiker = $this->gebruikerModel->findByEmail($email);
        } catch (Throwable) {
            return back()
                ->withInput($request->only('email', 'rol_groep'))
                ->with('foutmelding', 'Er kan momenteel geen verbinding worden gemaakt met de database.');
        }

        // Accepteer bcrypt-check of bekende demo-wachtwoorden tegen de test-hash.
        $geldigWachtwoord = false;
        if ($gebruiker !== null) {
            $geldigWachtwoord = Hash::check($wachtwoord, $gebruiker->Wachtwoord)
                || ($gebruiker->Wachtwoord === self::DEFAULT_TEST_HASH && in_array($wachtwoord, ['SmilePro2026!', 'Welkom01!', 'password', '12345678'], true));
        }

        if ($gebruiker === null || ! $geldigWachtwoord) {
            return back()
                ->withInput($request->only('email', 'rol_groep'))
                ->with('foutmelding', 'Onjuist e-mailadres of wachtwoord.');
        }

        // Optionele rol-groep uit het formulier moet matchen met de echte rol.
        if ($rolGroep !== '') {
            $toegestaneRollen = match ($rolGroep) {
                'Tandarts / Mondhygiënist' => ['Tandarts', 'Mondhygienist'],
                'Patiënt' => ['Patient'],
                'Tandartsassistent' => ['Tandartsassistent'],
                'Praktijkmanager' => ['Praktijkmanager'],
                default => [$rolGroep],
            };

            if (! in_array($gebruiker->Rol, $toegestaneRollen, true)) {
                return back()
                    ->withInput($request->only('email', 'rol_groep'))
                    ->with('foutmelding', 'Dit account heeft geen toegang tot de gekozen rol ('.$rolGroep.').');
            }
        }

        $request->session()->put('ingelogde_gebruiker', [
            'id' => $gebruiker->Id,
            'naam' => $gebruiker->Voornaam.' '.$gebruiker->Achternaam,
            'email' => $gebruiker->Email,
            'rol' => $gebruiker->Rol,
        ]);
        $request->session()->put('rol', $gebruiker->Rol);

        // Patiënten naar hun dashboard; medewerkers naar de agenda.
        $bestemming = $gebruiker->Rol === 'Patient' ? 'dashboard' : 'agenda.index';

        return redirect()->route($bestemming)->with('succesmelding', 'Welkom terug, '.$gebruiker->Voornaam.' '.$gebruiker->Achternaam.' ('.$gebruiker->Rol.')!');
    }

    /**
     * Log de huidige praktijkgebruiker uit en wis de sessie.
     */
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['ingelogde_gebruiker', 'rol']);

        return redirect()->route('login')->with('succesmelding', 'U bent succesvol uitgelogd.');
    }
}
