<?php

namespace App\Http\Controllers;

use App\Models\Beoordeling;
use Illuminate\Database\QueryException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * User story #1771: als praktijkmedewerker de beoordelingen en feedback van patiënten bekijken.
 */
class BeoordelingController extends Controller
{
    /**
     * Toon alle actieve beoordelingen met gemiddelde score en aantal.
     * Alleen bereikbaar voor praktijkmedewerkers (rol-middleware).
     */
    public function index(): Response
    {
        $beoordelingen = [];
        $gemiddelde = null;
        $aantal = 0;
        $fout = null;

        try {
            $query = Beoordeling::query()->where('is_actief', true);

            // Aggregaties vóór de detail-lijst ophalen.
            $aantal = (clone $query)->count();
            $gemiddelde = $aantal > 0 ? round((float) (clone $query)->avg('score'), 1) : null;

            $beoordelingen = $query->with('patient')
                ->orderByDesc('datum_aangemaakt')
                ->get()
                ->map(fn (Beoordeling $beoordeling) => [
                    'id' => $beoordeling->id,
                    'patient' => $beoordeling->patient?->volledigeNaam() ?? 'Onbekende patiënt',
                    'score' => $beoordeling->score,
                    'feedback' => $beoordeling->feedback,
                    'datum' => $beoordeling->datum_aangemaakt?->toIso8601String(),
                ]);
        } catch (QueryException $e) {
            report($e);
            $fout = 'De beoordelingen kunnen nu niet worden geladen. Probeer het later opnieuw.';
        }

        return Inertia::render('beoordelingen/index', [
            'beoordelingen' => $beoordelingen,
            'gemiddelde' => $gemiddelde,
            'aantal' => $aantal,
            'fout' => $fout,
        ]);
    }
}
