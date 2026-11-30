<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

        $this->neemRollenOverVanPraktijkaccounts();
    }

    /**
     * Praktijkaccounts (tabel Gebruiker) krijgen in users dezelfde rol.
     * Zonder dit staat de kolom rol op de standaardwaarde Patient.
     */
    private function neemRollenOverVanPraktijkaccounts(): void
    {
        if (! Schema::hasTable('Gebruiker') || ! Schema::hasColumn('users', 'practice_account_id')) {
            return;
        }

        foreach (DB::table('Gebruiker')->get(['Id', 'Rol']) as $account) {
            DB::table('users')
                ->where('practice_account_id', $account->Id)
                ->update(['rol' => $account->Rol]);
        }
    }
}
