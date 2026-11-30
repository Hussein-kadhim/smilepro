<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AgendaModel extends Model
{
    protected $table = 'Afspraak';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    /**
     * Haal het volledige agendaoverzicht op via Stored Procedure sp_GetAgendaOverzicht() (met JOIN fallback voor SQLite tests).
     */
    public function getAgendaOverzicht(): Collection
    {
        if (DB::getDriverName() === 'mysql') {
            return collect(DB::select('CALL sp_GetAgendaOverzicht()'));
        }

        return DB::table('Afspraak as a')
            ->join('Patient as p', 'a.PatientId', '=', 'p.Id')
            ->join('Medewerker as m', 'a.MedewerkerId', '=', 'm.Id')
            ->join('Gebruiker as g', 'm.GebruikerId', '=', 'g.Id')
            ->join('Behandeling as b', 'a.BehandelingId', '=', 'b.Id')
            ->select(
                'a.Id',
                'a.Datum',
                'a.Starttijd',
                'a.Eindtijd',
                'a.Status',
                'a.Opmerking',
                'p.Patientnummer',
                'p.Voornaam as PatientVoornaam',
                'p.Achternaam as PatientAchternaam',
                'p.Geboortedatum as PatientGeboortedatum',
                'g.Voornaam as BehandelaarVoornaam',
                'g.Achternaam as BehandelaarAchternaam',
                'm.Functie as BehandelaarFunctie',
                'b.Code as BehandelingCode',
                'b.Naam as BehandelingNaam',
                'b.DuurMinuten'
            )
            ->where('a.IsActief', 1)
            ->orderBy('a.Datum', 'asc')
            ->orderBy('a.Starttijd', 'asc')
            ->get();
    }

    /**
     * Haal de beschikbare tijdsloten op van de behandelaren via Stored Procedure sp_GetBeschikbaarheid().
     */
    public function getBeschikbaarheid(): Collection
    {
        if (DB::getDriverName() === 'mysql') {
            return collect(DB::select('CALL sp_GetBeschikbaarheid()'));
        }

        return DB::table('Beschikbaarheid as bs')
            ->join('Medewerker as m', 'bs.MedewerkerId', '=', 'm.Id')
            ->join('Gebruiker as g', 'm.GebruikerId', '=', 'g.Id')
            ->select(
                'bs.Id',
                'bs.Datum',
                'bs.Starttijd',
                'bs.Eindtijd',
                'bs.IsBeschikbaar',
                'bs.Opmerking',
                'g.Voornaam as BehandelaarVoornaam',
                'g.Achternaam as BehandelaarAchternaam',
                'm.Functie as BehandelaarFunctie'
            )
            ->where('bs.IsActief', 1)
            ->where('bs.IsBeschikbaar', 1)
            ->orderBy('bs.Datum', 'asc')
            ->orderBy('bs.Starttijd', 'asc')
            ->get();
    }
}
