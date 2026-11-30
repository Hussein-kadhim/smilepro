<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PatientModel extends Model
{
    protected $table = 'Patient';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    /**
     * Haal alle actieve patiënten op uit de database.
     */
    public function getAllPatienten(): Collection
    {
        return DB::table($this->table)
            ->select(
                'Id',
                'GebruikerId',
                'Patientnummer',
                'Voornaam',
                'Achternaam',
                'Geboortedatum',
                'Geslacht',
                'Telefoonnummer',
                'Email',
                'Adres',
                'IsActief',
                'Opmerking'
            )
            ->where('IsActief', 1)
            ->orderBy('Patientnummer', 'asc')
            ->get();
    }

    /**
     * Zoek actieve patiënten op voornaam, achternaam, volledige naam of patiëntnummer.
     */
    public function searchPatienten(string $zoekterm): Collection
    {
        $zoekterm = trim($zoekterm);

        if ($zoekterm === '') {
            return $this->getAllPatienten();
        }

        $tokens = preg_split('/\s+/', $zoekterm, -1, PREG_SPLIT_NO_EMPTY) ?: [$zoekterm];

        return DB::table($this->table)
            ->select(
                'Id',
                'GebruikerId',
                'Patientnummer',
                'Voornaam',
                'Achternaam',
                'Geboortedatum',
                'Geslacht',
                'Telefoonnummer',
                'Email',
                'Adres',
                'IsActief',
                'Opmerking'
            )
            ->where('IsActief', 1)
            ->where(function ($query) use ($zoekterm, $tokens) {
                $like = '%' . $zoekterm . '%';
                $query->where('Patientnummer', 'like', $like)
                    ->orWhere('Voornaam', 'like', $like)
                    ->orWhere('Achternaam', 'like', $like);

                if (count($tokens) > 1) {
                    $query->orWhere(function ($subQuery) use ($tokens) {
                        foreach ($tokens as $token) {
                            $tokenLike = '%' . $token . '%';
                            $subQuery->where(function ($wordQuery) use ($tokenLike) {
                                $wordQuery->where('Voornaam', 'like', $tokenLike)
                                    ->orWhere('Achternaam', 'like', $tokenLike);
                            });
                        }
                    });
                }
            })
            ->orderBy('Patientnummer', 'asc')
            ->get();
    }

    /**
     * Haal één actieve patiënt op inclusief basisgegevens.
     */
    public function getPatientById(int $id): ?object
    {
        return DB::table($this->table)
            ->select(
                'Id',
                'GebruikerId',
                'Patientnummer',
                'Voornaam',
                'Achternaam',
                'Geboortedatum',
                'Geslacht',
                'Telefoonnummer',
                'Email',
                'Adres',
                'IsActief',
                'Opmerking'
            )
            ->where('Id', $id)
            ->where('IsActief', 1)
            ->first();
    }

    /**
     * Controleer of de patiënt actieve toestemming voor communicatie heeft.
     */
    public function heeftCommunicatieToestemming(int $patientId): bool
    {
        return DB::table('AvgToestemming')
            ->where('PatientId', $patientId)
            ->where('IsActief', 1)
            ->where('ToestemmingCommunicatie', 1)
            ->exists();
    }
}
