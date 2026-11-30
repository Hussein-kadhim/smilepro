<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $account = $request->session()->get('ingelogde_gebruiker');

        if (! isset($account['id']) && ! $request->user()) {
            return redirect()->guest(route('login'));
        }

        $overzicht = null;

        if (($account['rol'] ?? null) === 'Praktijkmanager' && isset($account['id'])) {
            try {
                $actief = DB::table('Gebruiker')->where('Id', $account['id'])
                    ->where('Rol', 'Praktijkmanager')->where('IsActief', true)->exists();
                abort_unless($actief, 403);

                $afspraken = DB::table('Afspraak')->where('IsActief', true)->count();
                $behandelingen = DB::table('Afspraak')->where('IsActief', true)
                    ->where('Status', 'Afgerond')->count();
                $facturen = DB::table('Factuur')->where('IsActief', true)->where('Status', 'Betaald');
                $omzet = $facturen->sum('Bedrag');

                if ($afspraken > 0 || $omzet > 0) {
                    $overzicht = compact('afspraken', 'behandelingen', 'omzet');
                }
            } catch (QueryException $exception) {
                report($exception);
            }
        }

        return view('praktijk-dashboard', compact('overzicht'));
    }
}
