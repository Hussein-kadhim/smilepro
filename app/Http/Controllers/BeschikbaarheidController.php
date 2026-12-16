<?php

namespace App\Http\Controllers;

use App\Models\BeschikbaarheidModel;
use App\Support\DatabaseScenario;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Throwable;

/**
 * Beschikbaarheid beheren: overzicht tonen en nieuwe werkdagen of tijdvakken toevoegen.
 */
class BeschikbaarheidController extends Controller
{
    /**
     * Beschikbare behandelkamers voor het toevoegformulier.
     *
     * @var list<string>
     */
    private const BEHANDELKAMERS = [
        'Kamer 1',
        'Kamer 2',
        'Kamer 3',
        'Preventiekamer 1',
        'Preventiekamer 2',
    ];

    public function __construct(
        protected BeschikbaarheidModel $beschikbaarheidModel
    ) {}

    /**
     * Toon het overzicht van alle beschikbare werkdagen en tijdvakken.
     */
    public function index(Request $request): View
    {
        $zoekterm = trim((string) $request->query('zoekterm', ''));
        $beschikbaarheden = collect();
        $foutmelding = null;

        try {
            DatabaseScenario::check($request, 'Beschikbaarheid');
            $beschikbaarheden = $this->beschikbaarheidModel->getBeschikbaarheidOverzicht();

            if ($zoekterm !== '') {
                $term = mb_strtolower($zoekterm);
                $beschikbaarheden = $beschikbaarheden->filter(function (object $item) use ($term): bool {
                    $zoekbaar = mb_strtolower(implode(' ', [
                        (string) ($item->BehandelaarVoornaam ?? ''),
                        (string) ($item->BehandelaarAchternaam ?? ''),
                        (string) ($item->BehandelaarFunctie ?? ''),
                        (string) ($item->Datum ?? ''),
                        (string) ($item->Starttijd ?? ''),
                        (string) ($item->Eindtijd ?? ''),
                        (string) ($item->Opmerking ?? ''),
                    ]));

                    return str_contains($zoekbaar, $term);
                })->values();
            }
        } catch (Throwable $e) {
            report($e);
            $foutmelding = 'De beschikbaarheidsgegevens zijn momenteel niet beschikbaar of tijdelijk niet bereikbaar. Probeer het later opnieuw.';
        }

        $aantalBehandelaren = $beschikbaarheden
            ->map(fn (object $item): string => trim((string) ($item->BehandelaarVoornaam ?? '').' '.(string) ($item->BehandelaarAchternaam ?? '')))
            ->filter()
            ->unique()
            ->count();

        $rol = $request->user()?->weergaveRol() ?? '';
        $magToevoegen = in_array($rol, ['Tandarts', 'Mondhygienist', 'Praktijkmanager'], true);

        return view('beschikbaarheid.beschikbaarheid_overzicht', [
            'title' => 'Beschikbaarheid',
            'beschikbaarheden' => $beschikbaarheden,
            'zoekterm' => $zoekterm,
            'foutmelding' => $foutmelding,
            'actiesucces' => session('actiesucces'),
            'actiefout' => session('actiefout'),
            'totaalTijdvakken' => $beschikbaarheden->count(),
            'aantalBehandelaren' => $aantalBehandelaren,
            'magToevoegen' => $magToevoegen,
        ]);
    }

    /**
     * Toon het formulier om een nieuwe beschikbare werkdag of tijdvak toe te voegen.
     */
    public function create(Request $request): View
    {
        $behandelaren = collect();
        $standaardMedewerkerId = null;
        $foutmelding = null;

        try {
            DatabaseScenario::check($request, 'Beschikbaarheid');
            $behandelaren = $this->beschikbaarheidModel->getBehandelaren();

            if ($request->user() !== null) {
                $standaardMedewerkerId = $this->beschikbaarheidModel->getMedewerkerIdVoorGebruiker($request->user());
            }
        } catch (Throwable $e) {
            report($e);
            $foutmelding = 'De behandelaargegevens zijn momenteel niet bereikbaar. Probeer het later opnieuw.';
        }

        return view('beschikbaarheid.beschikbaarheid_toevoegen', [
            'title' => 'Beschikbaarheid toevoegen',
            'behandelaren' => $behandelaren,
            'standaardMedewerkerId' => $standaardMedewerkerId,
            'behandelkamers' => self::BEHANDELKAMERS,
            'foutmelding' => $foutmelding,
            'actiefout' => session('actiefout'),
            'demoScenario' => $request->query('demo'),
        ]);
    }

    /**
     * Valideer en sla een nieuw beschikbaarheidstijdvak één keer op.
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make(
            $request->all(),
            [
                'medewerker_id' => ['required', 'integer'],
                'datum' => ['required', 'date_format:Y-m-d'],
                'starttijd' => ['required', 'date_format:H:i'],
                'eindtijd' => ['required', 'date_format:H:i', 'after:starttijd'],
                'is_beschikbaar' => ['required', 'in:0,1'],
                'behandelkamer' => ['nullable', 'string', 'max:60'],
                'opmerking' => ['nullable', 'string', 'max:250'],
            ],
            [
                'medewerker_id.required' => 'Selecteer een behandelaar.',
                'medewerker_id.integer' => 'De geselecteerde behandelaar is ongeldig.',
                'datum.required' => 'Vul een geldige datum in.',
                'datum.date_format' => 'Vul een geldige datum in (JJJJ-MM-DD).',
                'starttijd.required' => 'Vul een starttijd in.',
                'starttijd.date_format' => 'Gebruik een geldige starttijd (UU:MM).',
                'eindtijd.required' => 'Vul een eindtijd in.',
                'eindtijd.date_format' => 'Gebruik een geldige eindtijd (UU:MM).',
                'eindtijd.after' => 'De eindtijd moet later zijn dan de starttijd.',
                'is_beschikbaar.required' => 'Selecteer een status.',
                'is_beschikbaar.in' => 'De geselecteerde status is ongeldig.',
                'behandelkamer.max' => 'De naam van de behandelkamer mag maximaal 60 tekens bevatten.',
                'opmerking.max' => 'De opmerking mag maximaal 250 tekens bevatten.',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->route('beschikbaarheid.create', $this->demoQuery($request))
                ->withErrors($validator)
                ->withInput();
        }

        /** @var array{medewerker_id: int|string, datum: string, starttijd: string, eindtijd: string, is_beschikbaar: int|string, behandelkamer?: ?string, opmerking?: ?string} $validated */
        $validated = $validator->validated();
        $medewerkerId = (int) $validated['medewerker_id'];
        $datum = $validated['datum'];
        $starttijd = $validated['starttijd'];
        $eindtijd = $validated['eindtijd'];
        $isBeschikbaar = (int) $validated['is_beschikbaar'];
        $samengesteldeOpmerking = $this->stelOpmerkingSamen(
            $validated['behandelkamer'] ?? null,
            $validated['opmerking'] ?? null
        );

        if ($samengesteldeOpmerking !== null && mb_strlen($samengesteldeOpmerking) > 250) {
            return redirect()
                ->route('beschikbaarheid.create', $this->demoQuery($request))
                ->withErrors(['opmerking' => 'De opmerking inclusief behandelkamer mag maximaal 250 tekens bevatten.'])
                ->withInput();
        }

        try {
            DatabaseScenario::check($request, 'Beschikbaarheid');

            $behandelaren = $this->beschikbaarheidModel->getBehandelaren();
            $behandelaarBestaat = $behandelaren->contains(
                fn (object $item): bool => (int) ($item->Id ?? 0) === $medewerkerId
            );

            if (! $behandelaarBestaat) {
                return redirect()
                    ->route('beschikbaarheid.create', $this->demoQuery($request))
                    ->withErrors(['medewerker_id' => 'De geselecteerde behandelaar bestaat niet of is niet actief.'])
                    ->withInput();
            }

            if ($this->beschikbaarheidModel->heeftOverlappendTijdvak($medewerkerId, $datum, $starttijd, $eindtijd)) {
                return redirect()
                    ->route('beschikbaarheid.create', $this->demoQuery($request))
                    ->withErrors([
                        'starttijd' => 'Voor deze behandelaar bestaat op deze datum al een overlappend tijdvak.',
                    ])
                    ->withInput();
            }

            $this->beschikbaarheidModel->addBeschikbaarheid([
                'medewerker_id' => $medewerkerId,
                'datum' => $datum,
                'starttijd' => $starttijd,
                'eindtijd' => $eindtijd,
                'is_beschikbaar' => $isBeschikbaar,
                'opmerking' => $samengesteldeOpmerking,
            ]);
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('beschikbaarheid.create', $this->demoQuery($request))
                ->with('actiefout', 'De beschikbaarheid kon niet worden opgeslagen omdat de database momenteel niet bereikbaar is. Probeer het later opnieuw.')
                ->withInput();
        }

        return redirect()
            ->route('beschikbaarheid.index')
            ->with('actiesucces', 'Beschikbaarheid voor '.Carbon::parse($datum)->format('d-m-Y').' ('.$starttijd.' – '.$eindtijd.') is succesvol toegevoegd.');
    }

    /**
     * Combineer optionele behandelkamer en opmerking voor opslag in Beschikbaarheid.Opmerking.
     */
    private function stelOpmerkingSamen(?string $behandelkamer, ?string $opmerking): ?string
    {
        $kamer = trim((string) $behandelkamer);
        $tekst = trim((string) $opmerking);

        if ($kamer === '' && $tekst === '') {
            return null;
        }

        if ($kamer === '') {
            return $tekst;
        }

        if ($tekst === '') {
            return $kamer;
        }

        return $kamer.' – '.$tekst;
    }

    /**
     * Behoud de lokale demo-queryparameter tijdens redirects.
     *
     * @return array<string, string>
     */
    private function demoQuery(Request $request): array
    {
        $demo = $request->query('demo');

        if (is_string($demo) && $demo !== '') {
            return ['demo' => $demo];
        }

        return [];
    }
}
