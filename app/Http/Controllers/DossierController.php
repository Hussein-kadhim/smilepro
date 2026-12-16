<?php

namespace App\Http\Controllers;

use App\Models\DossierModel;
use App\Support\DatabaseScenario;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

/**
 * Dossieroverzicht: medische dossiers, allergieën en behandelhistorie.
 */
class DossierController extends Controller
{
    public function __construct(
        protected DossierModel $dossierModel
    ) {}

    /**
     * Toon het dossieroverzicht met medische gegevens en behandelhistorie.
     * Telt actieve dossiers en patiënten met medische alerts (allergieën).
     */
    public function index(Request $request): View
    {
        $zoekterm = trim((string) $request->query('zoekterm', ''));
        $dossiers = collect();
        $foutmelding = null;

        try {
            DatabaseScenario::check($request, 'MedischDossier');
            $dossiers = $this->dossierModel->getDossierOverzicht();

            if ($zoekterm !== '') {
                $term = mb_strtolower($zoekterm);
                $dossiers = $dossiers->filter(function ($item) use ($term) {
                    $zoekbaar = mb_strtolower(implode(' ', [
                        $item->PatientVoornaam,
                        $item->PatientAchternaam,
                        $item->Patientnummer,
                        $item->Allergieen,
                        $item->Medicatie,
                        $item->Tandstatus,
                        $item->Behandelplan,
                        $item->LaatsteBehandeling,
                        $item->BehandelaarNaam,
                    ]));

                    return str_contains($zoekbaar, $term);
                })->values();
            }
        } catch (Throwable $e) {
            $foutmelding = 'De dossiergegevens zijn momenteel niet beschikbaar of tijdelijk niet bereikbaar. Probeer het later opnieuw.';
        }

        $actieveDossiers = $dossiers->count();

        // Alleen echte allergieën tellen als medische alert, niet "geen"/"geen bekend".
        $medischeAlerts = $dossiers->filter(function ($item) {
            $allergie = mb_strtolower(trim((string) ($item->Allergieen ?? '')));

            return $allergie !== '' && ! in_array($allergie, ['geen', 'geen bekend', 'geen allergieën', '-'], true);
        })->count();

        $rol = $request->user()?->weergaveRol() ?? '';
        $magBehandelingToevoegen = in_array($rol, ['Tandarts', 'Mondhygienist', 'Praktijkmanager'], true);

        return view('dossier.dossier_overzicht', [
            'title' => 'Dossieroverzicht',
            'dossiers' => $dossiers,
            'zoekterm' => $zoekterm,
            'foutmelding' => $foutmelding,
            'actiesucces' => session('actiesucces'),
            'actiefout' => session('actiefout'),
            'actieveDossiers' => $actieveDossiers,
            'medischeAlerts' => $medischeAlerts,
            'magBehandelingToevoegen' => $magBehandelingToevoegen,
        ]);
    }
}
