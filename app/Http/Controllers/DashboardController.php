<?php

namespace App\Http\Controllers;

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
        $accountId = $user ? $user->getAttribute('practice_account_id') : ($account['id'] ?? null);

        if ($accountId !== null) {
            try {
                $actief = DB::table('Gebruiker')->where('Id', $accountId)
                    ->where('Rol', 'Praktijkmanager')->where('IsActief', true)->exists();

                if ($actief) {
                    $afspraken = DB::table('Afspraak')->where('IsActief', true)->count();
                    $behandelingen = DB::table('Afspraak')->where('IsActief', true)
                        ->where('Status', 'Afgerond')->count();
                    $omzet = DB::table('Factuur')->where('IsActief', true)->where('Status', 'Betaald')->sum('Bedrag');

                    if ($afspraken > 0 || $omzet > 0) {
                        $overzicht = compact('afspraken', 'behandelingen', 'omzet');
                    }
                }
            } catch (QueryException $exception) {
                report($exception);
            }
        }

        return Inertia::render('dashboard', [
            'overzicht' => $overzicht,
            'afsprakenUrl' => route('afspraken.index'),
        ]);
    }
}
