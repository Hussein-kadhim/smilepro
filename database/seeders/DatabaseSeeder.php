<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Demo-accounts voor SmilePro (wachtwoord van alle accounts: password).
     */
    public function run(): void
    {
        $patientGebruiker = User::factory()->create([
            'name' => 'Sanne de Vries',
            'email' => 'patient@smilepro.test',
            'rol' => 'Patient',
        ]);

        Patient::factory()->create([
            'gebruiker_id' => $patientGebruiker->id,
            'patientnummer' => 'P000001',
            'voornaam' => 'Sanne',
            'achternaam' => 'de Vries',
            'email' => 'patient@smilepro.test',
        ]);

        User::factory()->create([
            'name' => 'Tandarts Jansen',
            'email' => 'tandarts@smilepro.test',
            'rol' => 'Tandarts',
        ]);

        // Demo-data per functionaliteit, alleen als de seeder op deze branch bestaat.
        foreach (['MeldingEnTipSeeder', 'BeoordelingSeeder', 'AvgToestemmingSeeder'] as $seeder) {
            if (class_exists(__NAMESPACE__.'\\'.$seeder)) {
                $this->call(__NAMESPACE__.'\\'.$seeder);
            }
        }
    }
}
