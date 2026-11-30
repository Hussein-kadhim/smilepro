<?php

namespace App\Http\Controllers;

use App\Models\AvgToestemming;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * User story #1809: als patiënt de AVG-privacyregels, mijn rechten en mijn toestemming bekijken.
 */
class PrivacyController extends Controller
{
    /**
     * Toon privacyregels, rechten en de actuele AVG-toestemming van de patiënt.
     */
    public function index(Request $request): Response
    {
        $patient = $request->user()->patient;
        $toestemming = null;
        $fout = null;

        if (! $patient) {
            $fout = 'Er zijn geen patiëntgegevens aan uw account gekoppeld. Neem contact op met de praktijk.';
        } else {
            try {
                // De meest recente actieve toestemming telt.
                $record = AvgToestemming::query()
                    ->where('patient_id', $patient->id)
                    ->where('is_actief', true)
                    ->orderByDesc('datum_akkoord')
                    ->first();

                if ($record) {
                    $toestemming = [
                        'gegevensverwerking' => $record->toestemming_gegevensverwerking,
                        'communicatie' => $record->toestemming_communicatie,
                        'datum_akkoord' => $record->datum_akkoord->toIso8601String(),
                    ];
                }
            } catch (QueryException $e) {
                report($e);
                $fout = 'Uw toestemming kan nu niet worden geladen. Probeer het later opnieuw.';
            }
        }

        return Inertia::render('privacy/index', [
            // Statische teksten uit config/privacy.php.
            'gegevens' => config('privacy.gegevens'),
            'rechten' => config('privacy.rechten'),
            'toestemming' => $toestemming,
            'fout' => $fout,
        ]);
    }
}
