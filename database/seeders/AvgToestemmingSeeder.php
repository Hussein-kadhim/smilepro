<?php

namespace Database\Seeders;

use App\Models\AvgToestemming;
use App\Models\Patient;
use Illuminate\Database\Seeder;

/**
 * Demo-toestemming voor de demo-patiënt (P000001).
 */
class AvgToestemmingSeeder extends Seeder
{
    public function run(): void
    {
        $patient = Patient::where('patientnummer', 'P000001')->first();

        if (! $patient) {
            return;
        }

        AvgToestemming::create([
            'patient_id' => $patient->id,
            'toestemming_gegevensverwerking' => true,
            'toestemming_communicatie' => false,
            'datum_akkoord' => now()->subMonths(2),
        ]);
    }
}
