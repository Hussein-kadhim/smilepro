<?php

namespace App\Http\Controllers;

use App\Models\PatientAfspraken;
use App\Support\DatabaseScenario;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Toont het dashboard na inloggen: praktijkcijfers voor managers, recente afspraken voor iedereen.
 */
class DashboardController extends Controller
{
    /**
     * Bouw het dashboard op basis van rol en beschikbare gegevens.
     * Praktijkmanagers zien totalen; andere rollen zien vooral hun recente afspraken.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        $account = $request->session()->get('ingelogde_gebruiker');
        $user = $request->user();

        // Zonder sessie of Fortify-login mag het dashboard niet open.
        if (! isset($account['id']) && ! $user) {
            return redirect()->guest(route('login'));
        }

        $overzicht = null;
        $recenteAfspraken = collect();
        $praktijkmanager = false;
        $gegevensOnbeschikbaar = false;
        $accountId = $user ? $user->getAttribute('practice_account_id') : ($account['id'] ?? null);

        try {
            DatabaseScenario::check($request, 'Afspraak');
            if ($accountId !== null) {
                // Alleen actieve praktijkmanagers krijgen aggregaties te zien.
                $praktijkmanager = DB::table('Gebruiker')->where('Id', $accountId)
                    ->where('Rol', 'Praktijkmanager')->where('IsActief', true)->exists();

                if ($praktijkmanager) {
                    $afspraken = DB::table('Afspraak')->where('IsActief', true)->count();
                    $behandelingen = DB::table('Afspraak')->where('IsActief', true)
                        ->where('Status', 'Afgerond')->count();
                    $omzet = DB::table('Factuur')->where('IsActief', true)->where('Status', 'Betaald')->sum('Bedrag');

                    // Leeg dashboard niet forceren als er nog geen cijfers zijn.
                    if ($afspraken > 0 || $omzet > 0) {
                        $overzicht = compact('afspraken', 'behandelingen', 'omzet');
                    }
                }

                // Iedereen met een account ziet de laatste drie eigen afspraken.
                $recenteAfspraken = PatientAfspraken::forAccount((int) $accountId)
                    ->orderByDesc('afspraak.Datum')->orderByDesc('afspraak.Starttijd')
                    ->limit(3)->get();
            }
        } catch (QueryException $exception) {
            report($exception);
            $overzicht = null;
            $gegevensOnbeschikbaar = true;
        }

        return view('dashboard', [
            'overzicht' => $overzicht,
            'recenteAfspraken' => $recenteAfspraken,
            'praktijkmanager' => $praktijkmanager,
            'gegevensOnbeschikbaar' => $gegevensOnbeschikbaar,
            'naam' => $user?->name ?? ($account['naam'] ?? null),
            'afsprakenUrl' => route('afspraken.index'),
            'profielUrl' => $user ? route('profile.edit') : null,
        ]);
    }
}
