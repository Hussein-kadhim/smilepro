<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DossierModel extends Model
{
    protected $table = 'MedischDossier';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    /**
     * Haal het volledige dossieroverzicht op inclusief patiëntgegevens en laatste behandelhistorie.
     */
    public function getDossierOverzicht(): Collection
    {
        if (DB::getDriverName() === 'mysql') {
            return collect(DB::select('CALL sp_GetDossierOverzicht()'));
        }

        $dossiers = DB::table('MedischDossier as md')
            ->join('Patient as p', 'md.PatientId', '=', 'p.Id')
            ->select(
                'md.Id',
                'md.PatientId',
                'md.Allergieen',
                'md.Medicatie',
                'md.Tandstatus',
                'md.ParodontaleStatus',
                'md.Behandelplan',
                'md.MedischeNotities',
                'p.Patientnummer',
                'p.Voornaam as PatientVoornaam',
                'p.Achternaam as PatientAchternaam',
                'p.Geboortedatum as PatientGeboortedatum'
            )
            ->where('md.IsActief', 1)
            ->orderBy('p.Patientnummer', 'asc')
            ->get();

        return $dossiers->map(function ($dossier) {
            $laatsteAfspraak = DB::table('Afspraak as a')
                ->join('Behandeling as b', 'a.BehandelingId', '=', 'b.Id')
                ->join('Medewerker as m', 'a.MedewerkerId', '=', 'm.Id')
                ->join('Gebruiker as g', 'm.GebruikerId', '=', 'g.Id')
                ->select(
                    'b.Naam as LaatsteBehandeling',
                    'a.Datum as LaatsteBehandelingDatum',
                    'g.Voornaam as BehandelaarVoornaam',
                    'g.Achternaam as BehandelaarAchternaam'
                )
                ->where('a.PatientId', $dossier->PatientId)
                ->where('a.IsActief', 1)
                ->orderBy('a.Datum', 'desc')
                ->orderBy('a.Starttijd', 'desc')
                ->first();

            $dossier->LaatsteBehandeling = $laatsteAfspraak->LaatsteBehandeling ?? null;
            $dossier->LaatsteBehandelingDatum = $laatsteAfspraak->LaatsteBehandelingDatum ?? null;
            $dossier->BehandelaarNaam = $laatsteAfspraak
                ? trim($laatsteAfspraak->BehandelaarVoornaam . ' ' . $laatsteAfspraak->BehandelaarAchternaam)
                : null;

            return $dossier;
        });
    }
}
