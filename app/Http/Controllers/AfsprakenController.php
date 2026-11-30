<?php

namespace App\Http\Controllers;

use App\Models\PatientAfspraken;
use App\Support\DatabaseScenario;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Toont de eigen afspraken van de ingelogde patiënt.
 */
class AfsprakenController extends Controller
{
    /**
     * Laad de afspraken voor het gekoppelde praktijkaccount.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $accountId = $user?->getAttribute('practice_account_id');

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

        return view('afspraken.index', compact('afspraken', 'databasefout'));
    }
}
