<?php

namespace App\Http\Controllers;

use App\Models\FactuurModel;
use App\Support\DatabaseScenario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Throwable;

/**
 * Facturenoverzicht en downloadacties voor de praktijk.
 */
class FactuurController extends Controller
{
    public function __construct(
        protected FactuurModel $factuurModel
    ) {}

    /**
     * Toon het facturenoverzicht met betaalstatussen en totalen.
     * Optioneel zoeken op factuurnummer, patiënt of status.
     */
    public function index(Request $request): View
    {
        $zoekterm = trim((string) $request->query('zoekterm', ''));
        $facturen = collect();
        $foutmelding = null;

        try {
            DatabaseScenario::check($request, 'Factuur');
            $facturen = $zoekterm !== ''
                ? $this->factuurModel->searchFacturen($zoekterm)
                : $this->factuurModel->getFacturenOverzicht();
        } catch (Throwable $e) {
            $foutmelding = 'De factuurgegevens zijn momenteel niet beschikbaar of tijdelijk niet bereikbaar. Probeer het later opnieuw.';
        }

        // Totalen voor de overzichtskaarten boven de tabel.
        $totaalOpenstaand = $facturen->where('Status', 'Openstaand')->sum('Bedrag');
        $totaalBetaald = $facturen->where('Status', 'Betaald')->sum('Bedrag');
        $totaalVervallen = $facturen->where('Status', 'Vervallen')->sum('Bedrag');

        return view('factuur.factuur_overzicht', [
            'title' => 'Facturenoverzicht',
            'facturen' => $facturen,
            'zoekterm' => $zoekterm,
            'foutmelding' => $foutmelding,
            'actiefout' => session('actiefout'),
            'actiesucces' => session('actiesucces'),
            'totaalOpenstaand' => $totaalOpenstaand,
            'totaalBetaald' => $totaalBetaald,
            'totaalVervallen' => $totaalVervallen,
        ]);
    }

    /**
     * Download een factuur als tekstbestand.
     * Vervallen facturen mogen niet worden gedownload (unhappy path).
     */
    public function download(int $id): Response|RedirectResponse
    {
        $factuur = $this->factuurModel->getFactuurById($id);

        if ($factuur === null) {
            return redirect()
                ->route('factuur.index')
                ->with('actiefout', 'Deze factuur is niet gevonden of niet beschikbaar.');
        }

        // Unhappy path: eerst betaling oplossen voordat download mag.
        if ($factuur->Status === 'Vervallen') {
            return redirect()
                ->route('factuur.index')
                ->with('actiefout', 'Download mislukt: factuur '.$factuur->Factuurnummer.' is vervallen. Los eerst de openstaande betaling op voordat je kunt downloaden.');
        }

        $inhoud = implode("\n", [
            'SmilePro factuur',
            'Factuurnummer: '.$factuur->Factuurnummer,
            'Datum: '.$factuur->Factuurdatum,
            'Patiënt: '.$factuur->PatientVoornaam.' '.$factuur->PatientAchternaam.' ('.$factuur->Patientnummer.')',
            'Bedrag: EUR '.number_format((float) $factuur->Bedrag, 2, '.', ''),
            'Status: '.$factuur->Status,
        ]);

        return response($inhoud, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$factuur->Factuurnummer.'.txt"',
        ]);
    }
}
