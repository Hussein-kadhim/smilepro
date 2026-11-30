<?php

namespace App\Http\Controllers;

use App\Models\PatientAfspraken;
use App\Support\DatabaseScenario;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AfsprakenController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        $account = $request->session()->get('ingelogde_gebruiker');
        $user = $request->user();

        if (! $user && ! isset($account['id'])) {
            return redirect()->guest(route('login'));
        }

        $accountId = $user ? $user->getAttribute('practice_account_id') : ($account['id'] ?? null);

        $databasefout = false;
        try {
            DatabaseScenario::check($request, 'Afspraak');
            $afspraken = $accountId === null ? collect() : PatientAfspraken::forAccount((int) $accountId)
                ->orderBy('afspraak.Datum')->orderBy('afspraak.Starttijd')
                ->get();
        } catch (QueryException $exception) {
            report($exception);
            $databasefout = true;
            $afspraken = collect();
        }

        return Inertia::render('afspraken/index', compact('afspraken', 'databasefout'));
    }
}
