<?php

namespace App\Http\Controllers;

use App\Models\BehandelingModel;
use App\Support\DatabaseScenario;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

/**
 * Behandeling toevoegen aan het medisch dossier van een patiënt.
 */
class BehandelingController extends Controller
{
    /**
     * Toegestane statussen voor een behandeling in tabel Afspraak.
     *
     * @var list<string>
     */
    private const STATUSSEN = [
        'Afgerond',
        'Gepland',
        'Geaccepteerd',
    ];

    /**
     * Standaard keuzes voor het bijwerken van MedischDossier.Tandstatus.
     *
     * @var list<string>
     */
    private const TANDSTATUSSEN = [
        'Gaaf gebit',
        'Composietvulling geplaatst',
        'Tandsteen verwijderd, tandvlees rustig',
        'Wortelkanaalbehandeling uitgevoerd',
        'Beugel en orthodontie bijgesteld',
        'Diepe cariës – vervolgbehandeling nodig',
    ];

    public function __construct(
        protected BehandelingModel $behandelingModel
    ) {}

    /**
     * Toon het formulier om een uitgevoerde behandeling toe te voegen aan een dossier.
     */
    public function create(Request $request): View
    {
        $patientDossiers = collect();
        $behandelaren = collect();
        $behandelingen = collect();
        $standaardMedewerkerId = null;
        $foutmelding = null;

        try {
            DatabaseScenario::check($request, 'Afspraak');
            $patientDossiers = $this->behandelingModel->getPatientDossiers();
            $behandelaren = $this->behandelingModel->getBehandelaren();
            $behandelingen = $this->behandelingModel->getBehandelingen();

            if ($request->user() !== null) {
                $standaardMedewerkerId = $this->behandelingModel->getMedewerkerIdVoorGebruiker($request->user());
            }
        } catch (Throwable $e) {
            report($e);
            $foutmelding = 'De dossier- en behandelgegevens zijn momenteel niet bereikbaar. Probeer het later opnieuw.';
        }

        return view('behandeling.behandeling_toevoegen', [
            'title' => 'Behandeling toevoegen',
            'patientDossiers' => $patientDossiers,
            'behandelaren' => $behandelaren,
            'behandelingen' => $behandelingen,
            'standaardMedewerkerId' => $standaardMedewerkerId,
            'statussen' => self::STATUSSEN,
            'tandstatussen' => self::TANDSTATUSSEN,
            'foutmelding' => $foutmelding,
            'actiefout' => session('actiefout'),
            'demoScenario' => $request->query('demo'),
        ]);
    }

    /**
     * Valideer en sla een uitgevoerde behandeling één keer op in het patiëntdossier.
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make(
            $request->all(),
            [
                'patient_id' => ['required', 'integer'],
                'medewerker_id' => ['required', 'integer'],
                'behandeling_id' => ['required', 'integer'],
                'datum' => ['required', 'date_format:Y-m-d'],
                'starttijd' => ['required', 'date_format:H:i'],
                'eindtijd' => ['required', 'date_format:H:i', 'after:starttijd'],
                'status' => ['required', Rule::in(self::STATUSSEN)],
                'tandstatus' => ['nullable', 'string', 'max:255', Rule::in(self::TANDSTATUSSEN)],
                'opmerking' => ['nullable', 'string', 'max:250'],
            ],
            [
                'patient_id.required' => 'Selecteer een patiënt.',
                'patient_id.integer' => 'De geselecteerde patiënt is ongeldig.',
                'medewerker_id.required' => 'Selecteer een behandelaar.',
                'medewerker_id.integer' => 'De geselecteerde behandelaar is ongeldig.',
                'behandeling_id.required' => 'Selecteer een behandeling.',
                'behandeling_id.integer' => 'De geselecteerde behandeling is ongeldig.',
                'datum.required' => 'Vul een geldige datum in.',
                'datum.date_format' => 'Vul een geldige datum in (JJJJ-MM-DD).',
                'starttijd.required' => 'Vul een starttijd in.',
                'starttijd.date_format' => 'Gebruik een geldige starttijd (UU:MM).',
                'eindtijd.required' => 'Vul een eindtijd in.',
                'eindtijd.date_format' => 'Gebruik een geldige eindtijd (UU:MM).',
                'eindtijd.after' => 'De eindtijd moet later zijn dan de starttijd.',
                'status.required' => 'Selecteer een status.',
                'status.in' => 'De geselecteerde status is ongeldig.',
                'tandstatus.in' => 'De geselecteerde tandstatus is ongeldig.',
                'tandstatus.max' => 'De tandstatus mag maximaal 255 tekens bevatten.',
                'opmerking.max' => 'De opmerking mag maximaal 250 tekens bevatten.',
            ]
        );

        if ($validator->fails()) {
            return redirect()
                ->route('behandeling.create', $this->demoQuery($request))
                ->withErrors($validator)
                ->withInput();
        }

        /** @var array{patient_id: int|string, medewerker_id: int|string, behandeling_id: int|string, datum: string, starttijd: string, eindtijd: string, status: string, tandstatus?: ?string, opmerking?: ?string} $validated */
        $validated = $validator->validated();
        $patientId = (int) $validated['patient_id'];
        $medewerkerId = (int) $validated['medewerker_id'];
        $behandelingId = (int) $validated['behandeling_id'];
        $datum = $validated['datum'];
        $starttijd = $validated['starttijd'];
        $eindtijd = $validated['eindtijd'];
        $status = $validated['status'];
        $tandstatus = trim((string) ($validated['tandstatus'] ?? ''));
        $opmerking = trim((string) ($validated['opmerking'] ?? ''));

        try {
            DatabaseScenario::check($request, 'Afspraak');

            $patient = $this->behandelingModel->getPatientDossiers()->first(
                fn (object $item): bool => (int) ($item->PatientId ?? 0) === $patientId
            );

            if ($patient === null) {
                return redirect()
                    ->route('behandeling.create', $this->demoQuery($request))
                    ->withErrors(['patient_id' => 'Het geselecteerde patiëntdossier bestaat niet of is niet actief.'])
                    ->withInput();
            }

            $behandelaarBestaat = $this->behandelingModel->getBehandelaren()->contains(
                fn (object $item): bool => (int) ($item->Id ?? 0) === $medewerkerId
            );

            if (! $behandelaarBestaat) {
                return redirect()
                    ->route('behandeling.create', $this->demoQuery($request))
                    ->withErrors(['medewerker_id' => 'De geselecteerde behandelaar bestaat niet of is niet actief.'])
                    ->withInput();
            }

            $behandeling = $this->behandelingModel->getBehandelingen()->first(
                fn (object $item): bool => (int) ($item->Id ?? 0) === $behandelingId
            );

            if ($behandeling === null) {
                return redirect()
                    ->route('behandeling.create', $this->demoQuery($request))
                    ->withErrors(['behandeling_id' => 'De geselecteerde behandeling bestaat niet of is niet actief.'])
                    ->withInput();
            }

            if ($this->behandelingModel->heeftDubbeleBehandeling($patientId, $datum, $starttijd, $eindtijd)) {
                return redirect()
                    ->route('behandeling.create', $this->demoQuery($request))
                    ->withErrors([
                        'starttijd' => 'Voor deze patiënt bestaat op deze datum al een behandeling in dit tijdvak.',
                    ])
                    ->withInput();
            }

            $this->behandelingModel->addBehandeling([
                'patient_id' => $patientId,
                'medewerker_id' => $medewerkerId,
                'behandeling_id' => $behandelingId,
                'datum' => $datum,
                'starttijd' => $starttijd,
                'eindtijd' => $eindtijd,
                'status' => $status,
                'tandstatus' => $tandstatus !== '' ? $tandstatus : null,
                'opmerking' => $opmerking !== '' ? $opmerking : null,
            ]);
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('behandeling.create', $this->demoQuery($request))
                ->with('actiefout', 'De behandeling kon niet worden opgeslagen omdat de database momenteel niet bereikbaar is. Probeer het later opnieuw.')
                ->withInput();
        }

        $patientNaam = trim((string) ($patient->Voornaam ?? '').' '.(string) ($patient->Achternaam ?? ''));
        $behandelingNaam = (string) ($behandeling->Naam ?? 'Behandeling');

        return redirect()
            ->route('dossier.index')
            ->with('actiesucces', 'Behandeling "'.$behandelingNaam.'" voor '.$patientNaam.' op '.Carbon::parse($datum)->format('d-m-Y').' ('.$starttijd.' – '.$eindtijd.') is succesvol toegevoegd aan het dossier.');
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
