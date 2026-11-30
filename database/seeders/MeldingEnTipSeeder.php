<?php

namespace Database\Seeders;

use App\Models\MeldingEnTip;
use App\Models\Patient;
use Illuminate\Database\Seeder;

/**
 * Demo-meldingen en tips voor de demo-patiënt (P000001).
 */
class MeldingEnTipSeeder extends Seeder
{
    public function run(): void
    {
        $patient = Patient::where('patientnummer', 'P000001')->first();

        if (! $patient) {
            return;
        }

        $berichten = [
            ['Afspraakherinnering', 'Herinnering: controle op 2 december', 'U heeft op woensdag 2 december om 10:30 een controleafspraak bij tandarts Jansen. Kunt u niet? Annuleer dan uiterlijk 24 uur van tevoren.', false, 1],
            ['Behandeladvies', 'Advies na uw vulling', 'Eet en drink de eerste twee uur na de behandeling niets heets. Heeft u na drie dagen nog pijn, neem dan contact met ons op.', false, 3],
            ['Tip', 'Poets twee keer per dag twee minuten', 'Poets ’s ochtends en ’s avonds twee minuten met fluoridetandpasta en gebruik één keer per dag ragers of floss.', true, 7],
            ['Tip', 'Nieuwe tandenborstel', 'Vervang uw tandenborstel of opzetborstel elke drie maanden, of eerder als de haren uit elkaar staan.', true, 20],
        ];

        foreach ($berichten as [$type, $titel, $bericht, $gelezen, $dagenGeleden]) {
            $melding = MeldingEnTip::create([
                'patient_id' => $patient->id,
                'type' => $type,
                'titel' => $titel,
                'bericht' => $bericht,
                'is_gelezen' => $gelezen,
            ]);
            $melding->forceFill(['datum_aangemaakt' => now()->subDays($dagenGeleden)])->saveQuietly();
        }
    }
}
