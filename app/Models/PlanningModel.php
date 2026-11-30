<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PlanningModel extends Model
{
    protected $table = 'Afspraak';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    /**
     * Haal alle actieve afspraken op met planningsstatussen.
     */
    public function getPlanningOverzicht(?string $status = null): Collection
    {
        $query = DB::table('Afspraak as a')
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
                'g.Voornaam as BehandelaarVoornaam',
                'g.Achternaam as BehandelaarAchternaam',
                'm.Functie as BehandelaarFunctie',
                'b.Code as BehandelingCode',
                'b.Naam as BehandelingNaam',
                'b.DuurMinuten'
            )
            ->where('a.IsActief', 1);

        if ($status !== null && $status !== '') {
            $query->where('a.Status', $status);
        }

        return $query
            ->orderBy('a.Datum', 'asc')
            ->orderBy('a.Starttijd', 'asc')
            ->get();
    }

    /**
     * Zoek in het planningsoverzicht op patiënt, behandelaar, behandeling of status.
     */
    public function searchPlanning(string $zoekterm, ?string $status = null): Collection
    {
        $zoekterm = trim($zoekterm);
        $items = $this->getPlanningOverzicht($status);

        if ($zoekterm === '') {
            return $items;
        }

        $term = mb_strtolower($zoekterm);

        return $items->filter(function ($item) use ($term) {
            $zoekbaar = mb_strtolower(implode(' ', [
                $item->PatientVoornaam,
                $item->PatientAchternaam,
                $item->Patientnummer,
                $item->BehandelaarVoornaam,
                $item->BehandelaarAchternaam,
                $item->BehandelingNaam,
                $item->BehandelingCode,
                $item->Status,
                $item->Datum,
                $item->Starttijd,
            ]));

            return str_contains($zoekbaar, $term);
        })->values();
    }

    /**
     * Haal één actieve afspraak op met patiënt- en behandelgegevens.
     */
    public function getAfspraakById(int $id): ?object
    {
        return DB::table('Afspraak as a')
            ->join('Patient as p', 'a.PatientId', '=', 'p.Id')
            ->join('Behandeling as b', 'a.BehandelingId', '=', 'b.Id')
            ->select(
                'a.Id',
                'a.Datum',
                'a.Starttijd',
                'a.Status',
                'p.Patientnummer',
                'p.Voornaam as PatientVoornaam',
                'p.Achternaam as PatientAchternaam',
                'b.Naam as BehandelingNaam'
            )
            ->where('a.Id', $id)
            ->where('a.IsActief', 1)
            ->first();
    }

    /**
     * Bevestig een geplande afspraak.
     */
    public function bevestigAfspraak(int $id): bool
    {
        return DB::table('Afspraak')
            ->where('Id', $id)
            ->where('IsActief', 1)
            ->where('Status', 'Gepland')
            ->update(['Status' => 'Geaccepteerd']) > 0;
    }
}
