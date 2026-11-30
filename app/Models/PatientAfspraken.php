<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class PatientAfspraken
{
    public static function forAccount(int $accountId): Builder
    {
        return DB::table('Afspraak as afspraak')
            ->join('Patient as patient', 'patient.Id', '=', 'afspraak.PatientId')
            ->join('Gebruiker as account', 'account.Id', '=', 'patient.GebruikerId')
            ->join('Behandeling as behandeling', 'behandeling.Id', '=', 'afspraak.BehandelingId')
            ->where('account.Id', $accountId)
            ->where('account.Rol', 'Patient')
            ->where('account.IsActief', true)
            ->where('patient.IsActief', true)
            ->where('afspraak.IsActief', true)
            ->select(['afspraak.Id', 'afspraak.Datum', 'afspraak.Starttijd', 'afspraak.Eindtijd', 'afspraak.Status', 'behandeling.Naam']);
    }
}
