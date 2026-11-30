<?php

namespace App\Http\Controllers;

use App\Models\PlanningModel;
use App\Support\DatabaseScenario;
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
            'aantalGepland' => $statusTelling->get('Gepland', 0),
            'aantalGeaccepteerd' => $statusTelling->get('Geaccepteerd', 0),
            'aantalAfgerond' => $statusTelling->get('Afgerond', 0),
            'aantalGeannuleerd' => $statusTelling->get('Geannuleerd', 0),
        ]);
    }
}
