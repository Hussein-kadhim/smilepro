<?php

namespace App\Http\Controllers;

use App\Models\FactuurModel;
use App\Support\DatabaseScenario;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class FactuurController extends Controller
{
    public function __construct(
        protected FactuurModel $factuurModel
    ) {}

    /**
     * Toon het facturenoverzicht met betaalstatussen.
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

        $totaalOpenstaand = $facturen->where('Status', 'Openstaand')->sum('Bedrag');
        $totaalBetaald = $facturen->where('Status', 'Betaald')->sum('Bedrag');
        $totaalVervallen = $facturen->where('Status', 'Vervallen')->sum('Bedrag');

        return view('factuur.factuur_overzicht', [
            'title' => 'Facturenoverzicht',
            'facturen' => $facturen,
            'zoekterm' => $zoekterm,
            'foutmelding' => $foutmelding,
            'totaalOpenstaand' => $totaalOpenstaand,
            'totaalBetaald' => $totaalBetaald,
            'totaalVervallen' => $totaalVervallen,
        ]);
    }
}
