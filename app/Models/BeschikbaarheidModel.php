<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * Model voor het ophalen en opslaan van beschikbaarheidstijdvakken van behandelaren.
 */
class BeschikbaarheidModel extends Model
{
    protected $table = 'Beschikbaarheid';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    /**
     * Haal alle actieve tijdvakken (beschikbaar en niet beschikbaar) op voor het overzicht.
     *
     * @return Collection<int, stdClass>
     */
    public function getBeschikbaarheidOverzicht(): Collection
    {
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
            ->orderBy('bs.Datum', 'asc')
            ->orderBy('bs.Starttijd', 'asc')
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
                'm.Opmerking as Kamer',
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
     * Controleer of er voor deze behandelaar op dezelfde datum al een overlappend tijdvak bestaat.
     */
    public function heeftOverlappendTijdvak(int $medewerkerId, string $datum, string $starttijd, string $eindtijd): bool
    {
        $start = $this->normaliseerTijd($starttijd);
        $eind = $this->normaliseerTijd($eindtijd);

        return DB::table('Beschikbaarheid')
            ->where('MedewerkerId', $medewerkerId)
            ->where('Datum', $datum)
            ->where('IsActief', 1)
            ->where('Starttijd', '<', $eind)
            ->where('Eindtijd', '>', $start)
            ->exists();
    }

    /**
     * Voeg een nieuw beschikbaarheidstijdvak toe aan de tabel Beschikbaarheid.
     *
     * @param  array{medewerker_id: int, datum: string, starttijd: string, eindtijd: string, is_beschikbaar?: int, opmerking: ?string}  $data
     */
    public function addBeschikbaarheid(array $data): int
    {
        return DB::table('Beschikbaarheid')->insertGetId([
            'MedewerkerId' => $data['medewerker_id'],
            'Datum' => $data['datum'],
            'Starttijd' => $this->normaliseerTijd($data['starttijd']),
            'Eindtijd' => $this->normaliseerTijd($data['eindtijd']),
            'IsBeschikbaar' => $data['is_beschikbaar'] ?? 1,
            'IsActief' => 1,
            'Opmerking' => $data['opmerking'],
        ]);
    }

    /**
     * Normaliseer HH:MM naar HH:MM:SS voor consistente opslag en vergelijking.
     */
    private function normaliseerTijd(string $tijd): string
    {
        return strlen($tijd) === 5 ? $tijd.':00' : $tijd;
    }
}
