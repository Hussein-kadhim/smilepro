<?php

namespace App\Http\Controllers;

use App\Models\PatientModel;
use App\Support\DatabaseScenario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

/**
 * Patiëntenoverzicht en detailpagina, inclusief AVG-communicatietoestemming.
 */
class PatientController extends Controller
{
    public function __construct(
        protected PatientModel $patientModel
    ) {}

    /**
     * Toon en doorzoek het patiëntenoverzicht.
     */
    public function index(Request $request): View
    {
        $zoekterm = trim((string) $request->query('zoekterm', ''));
        $patienten = collect();
        $foutmelding = null;

        try {
            DatabaseScenario::check($request, 'Patient');
            if ($zoekterm !== '') {
                $patienten = $this->patientModel->searchPatienten($zoekterm);
            } else {
                $patienten = $this->patientModel->getAllPatienten();
            }
        } catch (Throwable $e) {
            $foutmelding = 'Er kan momenteel geen verbinding worden gemaakt met de patiëntgegevens. Probeer het later opnieuw.';
        }

        return view('patient.patient_overzicht', [
            'title' => 'Patiëntenoverzicht',
            'patienten' => $patienten,
            'zoekterm' => $zoekterm,
            'foutmelding' => $foutmelding,
            'actiefout' => session('actiefout'),
        ]);
    }

    /**
     * Toon de basisgegevens van één patiënt.
     * Zonder communicatietoestemming wordt openen geweigerd (AVG / unhappy path).
     */
    public function show(Request $request, int $id): View|RedirectResponse
    {
        $patient = null;
        $foutmelding = null;

        try {
            DatabaseScenario::check($request, 'Patient');
            $patient = $this->patientModel->getPatientById($id);

            if ($patient === null) {
                return redirect()
                    ->route('patient.index')
                    ->with('actiefout', 'Deze patiënt is niet gevonden of niet beschikbaar.');
            }

            // Unhappy path: geen AVG-communicatietoestemming → terug naar overzicht.
            if (! $this->patientModel->heeftCommunicatieToestemming($id)) {
                return redirect()
                    ->route('patient.index')
                    ->with('actiefout', 'Openen mislukt: patiënt '.$patient->Voornaam.' '.$patient->Achternaam.' ('.$patient->Patientnummer.') heeft geen toestemming voor communicatie. Vraag eerst AVG-toestemming aan.');
            }
        } catch (Throwable $e) {
            $foutmelding = 'Er kan momenteel geen verbinding worden gemaakt met de patiëntgegevens. Probeer het later opnieuw.';
        }

        return view('patient.patient_detail', [
            'title' => 'Patiëntgegevens',
            'patient' => $patient,
            'foutmelding' => $foutmelding,
        ]);
    }
}
