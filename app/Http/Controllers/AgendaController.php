<?php

namespace App\Http\Controllers;

use App\Models\AgendaModel;
use App\Support\DatabaseScenario;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class AgendaController extends Controller
{
    public function __construct(
        protected AgendaModel $agendaModel
    ) {}

    /**
     * Toon het agendaoverzicht met geplande afspraken en beschikbare tijdsloten.
     */
    public function index(Request $request): View
    {
        $zoekterm = trim((string) $request->query('zoekterm', ''));
        $afspraken = collect();
        $beschikbaarheid = collect();
        $foutmelding = null;

        try {
            DatabaseScenario::check($request, 'Afspraak');
            $afspraken = $this->agendaModel->getAgendaOverzicht();
            $beschikbaarheid = $this->agendaModel->getBeschikbaarheid();

            if ($zoekterm !== '') {
                $term = mb_strtolower($zoekterm);
                $afspraken = $afspraken->filter(function ($item) use ($term) {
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
        } catch (Throwable $e) {
            $foutmelding = 'De agendagegevens zijn momenteel niet beschikbaar of tijdelijk niet bereikbaar. Probeer het later opnieuw.';
        }

        $totaalAfspraken = $afspraken->count();
        $vrijeTijdsloten = $beschikbaarheid->count();
        $totaalSloten = $totaalAfspraken + $vrijeTijdsloten;

        // Samenvatting van behandelingen opbouwen
        $behandelingTelling = $afspraken
            ->groupBy('BehandelingNaam')
            ->map(fn ($groep, $naam) => $groep->count() . 'x ' . $naam)
            ->values()
            ->implode(' | ');

        return view('agenda.agenda_overzicht', [
            'title' => 'Agendaoverzicht',
            'afspraken' => $afspraken,
            'beschikbaarheid' => $beschikbaarheid,
            'zoekterm' => $zoekterm,
            'foutmelding' => $foutmelding,
            'totaalAfspraken' => $totaalAfspraken,
            'vrijeTijdsloten' => $vrijeTijdsloten,
            'totaalSloten' => $totaalSloten,
            'behandelingSamenvatting' => $behandelingTelling !== '' ? $behandelingTelling : 'Geen behandelingen',
        ]);
    }
}
