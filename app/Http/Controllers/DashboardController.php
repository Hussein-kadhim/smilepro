<?php

namespace App\Http\Controllers;

use App\Models\PatientAfspraken;
use App\Support\DatabaseScenario;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        $account = $request->session()->get('ingelogde_gebruiker');
        $user = $request->user();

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
                $praktijkmanager = DB::table('Gebruiker')->where('Id', $accountId)
                    ->where('Rol', 'Praktijkmanager')->where('IsActief', true)->exists();

                if ($praktijkmanager) {
                    $afspraken = DB::table('Afspraak')->where('IsActief', true)->count();
                    $behandelingen = DB::table('Afspraak')->where('IsActief', true)
                        ->where('Status', 'Afgerond')->count();
                    $omzet = DB::table('Factuur')->where('IsActief', true)->where('Status', 'Betaald')->sum('Bedrag');

                    if ($afspraken > 0 || $omzet > 0) {
                        $overzicht = compact('afspraken', 'behandelingen', 'omzet');
                    }
                } else {
                    $recenteAfspraken = PatientAfspraken::forAccount((int) $accountId)
                        ->orderByDesc('afspraak.Datum')->orderByDesc('afspraak.Starttijd')
                        ->limit(3)->get();
                }
            }
        } catch (QueryException $exception) {
            report($exception);
            $gegevensOnbeschikbaar = true;
        }

        return Inertia::render('dashboard', [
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
