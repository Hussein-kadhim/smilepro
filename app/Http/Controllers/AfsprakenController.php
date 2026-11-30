<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AfsprakenController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $account = $request->session()->get('ingelogde_gebruiker');

        if (! isset($account['id'])) {
            return redirect()->guest(route('login'));
        }

        abort_unless(($account['rol'] ?? null) === 'Patient', 403);

        try {
            $actief = DB::table('Gebruiker')->where('Id', $account['id'])
                ->where('Rol', 'Patient')->where('IsActief', true)->exists();
            abort_unless($actief, 403);

            $afspraken = DB::table('Afspraak as afspraak')
                ->join('Patient as patient', 'patient.Id', '=', 'afspraak.PatientId')
                ->join('Behandeling as behandeling', 'behandeling.Id', '=', 'afspraak.BehandelingId')
                ->where('patient.GebruikerId', $account['id'])
                ->where('patient.IsActief', true)
                ->where('afspraak.IsActief', true)
                ->orderBy('afspraak.Datum')->orderBy('afspraak.Starttijd')
                ->get(['afspraak.Datum', 'afspraak.Starttijd', 'afspraak.Eindtijd', 'afspraak.Status', 'behandeling.Naam']);
        } catch (QueryException $exception) {
            report($exception);
            $afspraken = collect();
        }

        return view('afspraken.index', compact('afspraken'));
    }
}
