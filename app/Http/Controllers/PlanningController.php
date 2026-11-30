<?php

namespace App\Http\Controllers;

use App\Models\PlanningModel;
use App\Support\DatabaseScenario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PlanningController extends Controller
{
    public function __construct(
        protected PlanningModel $planningModel
    ) {}

    /**
     * Toon het planningsoverzicht met afspraken en statussen.
     */
    public function index(Request $request): View
    {
        $zoekterm = trim((string) $request->query('zoekterm', ''));
        $status = trim((string) $request->query('status', ''));
        $afspraken = collect();
        $foutmelding = null;

        try {
            DatabaseScenario::check($request, 'Afspraak');
            $afspraken = $zoekterm !== ''
                ? $this->planningModel->searchPlanning($zoekterm, $status !== '' ? $status : null)
                : $this->planningModel->getPlanningOverzicht($status !== '' ? $status : null);
        } catch (Throwable $e) {
            $foutmelding = 'De planningsgegevens zijn momenteel niet beschikbaar of tijdelijk niet bereikbaar. Probeer het later opnieuw.';
        }

        $statusTelling = $afspraken
            ->groupBy('Status')
            ->map(fn ($groep) => $groep->count());

        return view('planning.planning_overzicht', [
            'title' => 'Planningsoverzicht',
            'afspraken' => $afspraken,
            'zoekterm' => $zoekterm,
            'status' => $status,
            'foutmelding' => $foutmelding,
            'actiefout' => session('actiefout'),
            'actiesucces' => session('actiesucces'),
            'aantalGepland' => $statusTelling->get('Gepland', 0),
            'aantalGeaccepteerd' => $statusTelling->get('Geaccepteerd', 0),
            'aantalAfgerond' => $statusTelling->get('Afgerond', 0),
            'aantalGeannuleerd' => $statusTelling->get('Geannuleerd', 0),
        ]);
    }

    /**
     * Bevestig een afspraak. Afgeronde afspraken kunnen niet meer worden bevestigd.
     */
    public function bevestigen(int $id): RedirectResponse
    {
        $afspraak = $this->planningModel->getAfspraakById($id);

        if ($afspraak === null) {
            return redirect()
                ->route('planning.index')
                ->with('actiefout', 'Deze afspraak is niet gevonden of niet beschikbaar.');
        }

        if ($afspraak->Status === 'Afgerond') {
            return redirect()
                ->route('planning.index')
                ->with('actiefout', 'Bevestigen mislukt: de afspraak van '.$afspraak->PatientVoornaam.' '.$afspraak->PatientAchternaam.' ('.$afspraak->BehandelingNaam.') is al afgerond en kan niet meer worden bevestigd.');
        }

        if ($afspraak->Status === 'Geaccepteerd') {
            return redirect()
                ->route('planning.index')
                ->with('actiesucces', 'Deze afspraak is al bevestigd.');
        }

        if (! $this->planningModel->bevestigAfspraak($id)) {
            return redirect()
                ->route('planning.index')
                ->with('actiefout', 'Bevestigen mislukt: de afspraak kon niet worden bijgewerkt.');
        }

        return redirect()
            ->route('planning.index')
            ->with('actiesucces', 'Afspraak van '.$afspraak->PatientVoornaam.' '.$afspraak->PatientAchternaam.' is bevestigd.');
    }
}
