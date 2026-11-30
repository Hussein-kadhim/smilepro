<?php

namespace App\Http\Controllers;

use App\Models\MeldingEnTip;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * User story #1762: als patiënt meldingen, behandeladvies en tips bekijken.
 */
class MeldingEnTipController extends Controller
{
    /**
     * Toon de meldingen en tips van de ingelogde patiënt.
     * Optioneel filteren op type (melding / tip / behandeling).
     */
    public function index(Request $request): View
    {
        $patient = $request->user()->patient;
        $type = $request->query('type');
        $fout = null;
        $meldingen = [];

        // Onbekend filter in de URL: alles tonen en de patiënt laten weten waarom.
        if ($type !== null && ! in_array($type, MeldingEnTip::TYPES, true)) {
            $fout = 'Dit filter bestaat niet. Alle meldingen worden getoond.';
            $type = null;
        }

        if (! $patient) {
            $fout = 'Er zijn geen patiëntgegevens aan uw account gekoppeld. Neem contact op met de praktijk.';
        } else {
            try {
                // Alleen actieve meldingen van deze patiënt, nieuwste eerst.
                $meldingen = MeldingEnTip::query()
                    ->where('patient_id', $patient->id)
                    ->where('is_actief', true)
                    ->when($type, fn ($query) => $query->where('type', $type))
                    ->orderByDesc('datum_aangemaakt')
                    ->get()
                    ->map(fn (MeldingEnTip $melding) => [
                        'id' => $melding->id,
                        'titel' => $melding->titel,
                        'bericht' => $melding->bericht,
                        'type' => $melding->type,
                        'is_gelezen' => $melding->is_gelezen,
                        'datum' => $melding->datum_aangemaakt?->toIso8601String(),
                    ]);
            } catch (QueryException $e) {
                report($e);
                $fout = 'De meldingen kunnen nu niet worden geladen. Probeer het later opnieuw.';
            }
        }

        return view('meldingen.index', [
            'meldingen' => $meldingen,
            'types' => MeldingEnTip::TYPES,
            'actiefType' => $type,
            'fout' => $fout,
        ]);
    }

    /**
     * Markeer één melding als gelezen.
     * Alleen de eigenaar (patiënt) mag dit doen.
     */
    public function markeerGelezen(Request $request, MeldingEnTip $melding): RedirectResponse
    {
        // Een patiënt mag alleen zijn eigen meldingen aanpassen.
        abort_unless($melding->patient_id === $request->user()->patient?->id, 403);

        $melding->update(['is_gelezen' => true]);

        return back()->with('status', 'melding-gelezen');
    }
}
