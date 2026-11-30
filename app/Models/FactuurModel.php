<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FactuurModel extends Model
{
    protected $table = 'Factuur';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    /**
     * Haal alle actieve facturen op met patiënt- en afspraakgegevens.
     */
    public function getFacturenOverzicht(): Collection
    {
        return DB::table('Factuur as f')
            ->join('Patient as p', 'f.PatientId', '=', 'p.Id')
            ->leftJoin('Afspraak as a', 'f.AfspraakId', '=', 'a.Id')
            ->leftJoin('Behandeling as b', 'a.BehandelingId', '=', 'b.Id')
            ->select(
                'f.Id',
                'f.Factuurnummer',
                'f.Factuurdatum',
                'f.Bedrag',
                'f.Status',
                'f.Opmerking',
                'p.Patientnummer',
                'p.Voornaam as PatientVoornaam',
                'p.Achternaam as PatientAchternaam',
                'b.Naam as BehandelingNaam',
                'b.Code as BehandelingCode'
            )
            ->where('f.IsActief', 1)
            ->orderBy('f.Factuurdatum', 'desc')
            ->orderBy('f.Factuurnummer', 'desc')
            ->get();
    }

    /**
     * Zoek facturen op nummer, status, patiënt of behandeling.
     */
    public function searchFacturen(string $zoekterm): Collection
    {
        $zoekterm = trim($zoekterm);

        if ($zoekterm === '') {
            return $this->getFacturenOverzicht();
        }

        $like = '%'.$zoekterm.'%';

        return DB::table('Factuur as f')
            ->join('Patient as p', 'f.PatientId', '=', 'p.Id')
            ->leftJoin('Afspraak as a', 'f.AfspraakId', '=', 'a.Id')
            ->leftJoin('Behandeling as b', 'a.BehandelingId', '=', 'b.Id')
            ->select(
                'f.Id',
                'f.Factuurnummer',
                'f.Factuurdatum',
                'f.Bedrag',
                'f.Status',
                'f.Opmerking',
                'p.Patientnummer',
                'p.Voornaam as PatientVoornaam',
                'p.Achternaam as PatientAchternaam',
                'b.Naam as BehandelingNaam',
                'b.Code as BehandelingCode'
            )
            ->where('f.IsActief', 1)
            ->where(function ($query) use ($like) {
                $query->where('f.Factuurnummer', 'like', $like)
                    ->orWhere('f.Status', 'like', $like)
                    ->orWhere('p.Patientnummer', 'like', $like)
                    ->orWhere('p.Voornaam', 'like', $like)
                    ->orWhere('p.Achternaam', 'like', $like)
                    ->orWhere('b.Naam', 'like', $like)
                    ->orWhere('b.Code', 'like', $like);
            })
            ->orderBy('f.Factuurdatum', 'desc')
            ->orderBy('f.Factuurnummer', 'desc')
            ->get();
    }

    /**
     * Haal één actieve factuur op.
     */
    public function getFactuurById(int $id): ?object
    {
        return DB::table('Factuur as f')
            ->join('Patient as p', 'f.PatientId', '=', 'p.Id')
            ->select(
                'f.Id',
                'f.Factuurnummer',
                'f.Factuurdatum',
                'f.Bedrag',
                'f.Status',
                'f.Opmerking',
                'p.Patientnummer',
                'p.Voornaam as PatientVoornaam',
                'p.Achternaam as PatientAchternaam'
            )
            ->where('f.Id', $id)
            ->where('f.IsActief', 1)
            ->first();
    }
}
