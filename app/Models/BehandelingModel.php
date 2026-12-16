<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * Model voor het ophalen van stamgegevens en het toevoegen van een uitgevoerde behandeling aan een patiëntdossier.
 */
class BehandelingModel extends Model
{
    protected $table = 'Afspraak';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    /**
     * Haal alle actieve patiënten met een actief medisch dossier op.
     *
     * @return Collection<int, stdClass>
     */
    public function getPatientDossiers(): Collection
    {
        return DB::table('MedischDossier as md')
            ->join('Patient as p', 'md.PatientId', '=', 'p.Id')
            ->select(
                'p.Id as PatientId',
                'md.Id as DossierId',
                'p.Patientnummer',
                'p.Voornaam',
                'p.Achternaam',
                'md.Tandstatus'
            )
            ->where('md.IsActief', 1)
            ->where('p.IsActief', 1)
            ->orderBy('p.Patientnummer', 'asc')
            ->get();
    }

    /**
     * Haal alle actieve behandelaren (tandartsen en mondhygiënisten) op.
     *
     * @return Collection<int, stdClass>
     */
    public function getBehandelaren(): Collection
    {
        return DB::table('Medewerker as m')
            ->join('Gebruiker as g', 'm.GebruikerId', '=', 'g.Id')
            ->select(
                'm.Id',
                'm.Functie',
                'm.Specialisatie',
                'g.Voornaam',
                'g.Achternaam',
                'g.Email'
            )
            ->where('m.IsActief', 1)
            ->where('g.IsActief', 1)
            ->whereIn('m.Functie', ['Tandarts', 'Mondhygienist'])
            ->orderBy('g.Voornaam', 'asc')
            ->orderBy('g.Achternaam', 'asc')
            ->get();
    }

    /**
     * Zoek het Medewerker-Id bij een ingelogde gebruiker op basis van praktijkaccount of e-mailadres.
     */
    public function getMedewerkerIdVoorGebruiker(User $user): ?int
    {
        $practiceAccountId = $user->getAttribute('practice_account_id');

        if ($practiceAccountId !== null) {
            $id = DB::table('Medewerker')
                ->where('GebruikerId', (int) $practiceAccountId)
                ->where('IsActief', 1)
                ->value('Id');

            if ($id !== null) {
                return (int) $id;
            }
        }

        $id = DB::table('Medewerker as m')
            ->join('Gebruiker as g', 'm.GebruikerId', '=', 'g.Id')
            ->where('g.Email', $user->email)
            ->where('m.IsActief', 1)
            ->value('m.Id');

        return $id !== null ? (int) $id : null;
    }

    /**
     * Haal alle actieve behandelcodes en -types op uit tabel Behandeling.
     *
     * @return Collection<int, stdClass>
     */
    public function getBehandelingen(): Collection
    {
        return DB::table('Behandeling')
            ->select('Id', 'Code', 'Naam', 'Omschrijving', 'DuurMinuten', 'Tarief')
            ->where('IsActief', 1)
            ->orderBy('Naam', 'asc')
            ->get();
    }

    /**
     * Controleer of er voor deze patiënt op dezelfde datum al een overlappende behandeling bestaat.
     */
    public function heeftDubbeleBehandeling(int $patientId, string $datum, string $starttijd, string $eindtijd): bool
    {
        $start = $this->normaliseerTijd($starttijd);
        $eind = $this->normaliseerTijd($eindtijd);

        return DB::table('Afspraak')
            ->where('PatientId', $patientId)
            ->where('Datum', $datum)
            ->where('IsActief', 1)
            ->where('Status', '!=', 'Geannuleerd')
            ->where('Starttijd', '<', $eind)
            ->where('Eindtijd', '>', $start)
            ->exists();
    }

    /**
     * Sla een uitgevoerde behandeling één keer op in Afspraak en werk optioneel de Tandstatus in MedischDossier bij.
     *
     * @param  array{patient_id: int, medewerker_id: int, behandeling_id: int, datum: string, starttijd: string, eindtijd: string, status: string, tandstatus: ?string, opmerking: ?string}  $data
     */
    public function addBehandeling(array $data): int
    {
        return DB::transaction(function () use ($data): int {
            $afspraakId = DB::table('Afspraak')->insertGetId([
                'PatientId' => $data['patient_id'],
                'MedewerkerId' => $data['medewerker_id'],
                'BehandelingId' => $data['behandeling_id'],
                'Datum' => $data['datum'],
                'Starttijd' => $this->normaliseerTijd($data['starttijd']),
                'Eindtijd' => $this->normaliseerTijd($data['eindtijd']),
                'Status' => $data['status'],
                'IsActief' => 1,
                'Opmerking' => $data['opmerking'],
            ]);

            if ($data['tandstatus'] !== null && $data['tandstatus'] !== '') {
                DB::table('MedischDossier')
                    ->where('PatientId', $data['patient_id'])
                    ->where('IsActief', 1)
                    ->update(['Tandstatus' => $data['tandstatus']]);
            }

            return $afspraakId;
        });
    }

    /**
     * Normaliseer HH:MM naar HH:MM:SS voor consistente opslag en vergelijking.
     */
    private function normaliseerTijd(string $tijd): string
    {
        return strlen($tijd) === 5 ? $tijd.':00' : $tijd;
    }
}
