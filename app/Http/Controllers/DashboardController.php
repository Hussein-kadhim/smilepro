<?php

namespace App\Http\Controllers;

use App\Models\PatientAfspraken;
use App\Models\User;
use App\Support\DatabaseScenario;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Toont het dashboard na Laravel-login: praktijkcijfers voor managers, recente afspraken voor anderen.
 */
class DashboardController extends Controller
{
    /**
     * Bouw het dashboard op basis van de rol van de ingelogde gebruiker.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $accountId = $user?->getAttribute('practice_account_id');
        $rol = $user?->rol;

        $overzicht = null;
        $recenteAfspraken = collect();
        $praktijkmanager = $rol === 'Praktijkmanager';
        $gegevensOnbeschikbaar = false;

        try {
            DatabaseScenario::check($request, 'Afspraak');
            if ($accountId !== null) {
                if ($praktijkmanager) {
                    $afspraken = DB::table('Afspraak')->where('IsActief', true)->count();
                    $behandelingen = DB::table('Afspraak')->where('IsActief', true)
                        ->where('Status', 'Afgerond')->count();
                    $omzet = DB::table('Factuur')->where('IsActief', true)->where('Status', 'Betaald')->sum('Bedrag');

                    if ($afspraken > 0 || $omzet > 0) {
                        $overzicht = compact('afspraken', 'behandelingen', 'omzet');
                    }
                }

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
            'naam' => $user?->name,
            'rol' => $rol,
            'afsprakenUrl' => $rol === 'Patient' ? route('afspraken.index') : route('planning.index'),
            'profielUrl' => route('profile.edit'),
            'isMedewerker' => in_array($rol, User::MEDEWERKER_ROLLEN, true),
        ]);
    }
}
