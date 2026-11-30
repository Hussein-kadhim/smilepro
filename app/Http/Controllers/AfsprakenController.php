<?php

namespace App\Http\Controllers;

use App\Models\PatientAfspraken;
use App\Support\DatabaseScenario;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Toont de eigen afspraken van de ingelogde patiënt of gekoppelde gebruiker.
 */
class AfsprakenController extends Controller
{
    /**
     * Laad de afspraken voor het huidige account en toon het Blade-overzicht.
     * Gasten zonder sessie of Fortify-login worden naar de login gestuurd.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        // Ondersteun zowel praktijk-sessie als Fortify-gebruiker.
        $account = $request->session()->get('ingelogde_gebruiker');
        $user = $request->user();

        if (! $user && ! isset($account['id'])) {
            return redirect()->guest(route('login'));
        }

        $accountId = $user ? $user->getAttribute('practice_account_id') : ($account['id'] ?? null);

        $databasefout = false;
        try {
            // Demo-scenario (?demo=unhappy) of echte databasefout afhandelen.
            DatabaseScenario::check($request, 'Afspraak');
            $afspraken = $accountId === null ? collect() : PatientAfspraken::forAccount((int) $accountId)
                ->orderBy('afspraak.Datum')->orderBy('afspraak.Starttijd')
                ->get();
        } catch (QueryException $exception) {
            report($exception);
            $databasefout = true;
            $afspraken = collect();
        }

        return view('afspraken.index', compact('afspraken', 'databasefout'));
    }
}
