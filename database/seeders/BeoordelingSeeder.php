<?php

namespace Database\Seeders;

use App\Models\Beoordeling;
use App\Models\Patient;
use Illuminate\Database\Seeder;

/**
 * Demo-beoordelingen van een paar patiënten.
 */
class BeoordelingSeeder extends Seeder
{
    public function run(): void
    {
        $demoPatient = Patient::where('patientnummer', 'P000001')->first();
        $patienten = collect([$demoPatient])->filter()->merge(Patient::factory()->count(3)->create());

        $beoordelingen = [
            [5, 'Heel vriendelijk ontvangen en goed uitgelegd wat er ging gebeuren.', 2],
            [4, 'Fijne behandeling, wel tien minuten moeten wachten.', 6],
            [3, null, 11],
            [5, 'De mondhygiënist nam echt de tijd. Aanrader!', 15],
        ];

        foreach ($beoordelingen as $i => [$score, $feedback, $dagenGeleden]) {
            $beoordeling = Beoordeling::create([
                'patient_id' => $patienten[$i % $patienten->count()]->id,
                'score' => $score,
                'feedback' => $feedback,
            ]);
            $beoordeling->forceFill(['datum_aangemaakt' => now()->subDays($dagenGeleden)])->saveQuietly();
        }
    }
}
