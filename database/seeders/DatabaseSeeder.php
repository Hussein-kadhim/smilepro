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
        $this->call([
            SmileProSeeder::class,
        ]);

        $patientGebruiker = User::firstOrCreate(
            ['email' => 'patient@smilepro.test'],
            [
                'name' => 'Sanne de Vries',
                'password' => bcrypt('password'),
                'rol' => 'Patient',
                'is_actief' => true,
                'email_verified_at' => now(),
            ]
        );

        Patient::firstOrCreate(
            ['patientnummer' => 'P000001'],
            [
                'gebruiker_id' => $patientGebruiker->id,
                'voornaam' => 'Sanne',
                'achternaam' => 'de Vries',
                'email' => 'patient@smilepro.test',
                'geboortedatum' => '1995-05-14',
                'geslacht' => 'Vrouw',
                'telefoonnummer' => '0612345678',
                'adres' => 'Kerkstraat 1, 3511 AA Utrecht',
                'is_actief' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'tandarts@smilepro.test'],
            [
                'name' => 'Tandarts Jansen',
                'password' => bcrypt('password'),
                'rol' => 'Tandarts',
                'is_actief' => true,
                'email_verified_at' => now(),
            ]
        );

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
