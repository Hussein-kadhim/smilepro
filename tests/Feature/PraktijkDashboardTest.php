<?php

namespace Tests\Feature;

use Database\Seeders\SmileProSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PraktijkDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function managerSession(): array
    {
        $managerId = DB::table('Gebruiker')->insertGetId([
            'Voornaam' => 'Test',
            'Achternaam' => 'Manager',
            'Email' => 'manager@example.test',
            'Wachtwoord' => bcrypt('password'),
            'Rol' => 'Praktijkmanager',
        ]);

        return ['ingelogde_gebruiker' => ['id' => $managerId, 'rol' => 'Praktijkmanager']];
    }

    public function test_manager_sees_aggregates_of_appointments_treatments_and_paid_invoices(): void
    {
        $this->seed(SmileProSeeder::class);

        $this->withSession($this->managerSession())->get(route('dashboard'))
            ->assertOk()->assertViewHas('overzicht', fn (array $data) => $data['afspraken'] === 4
                && $data['behandelingen'] === 1 && (float) $data['omzet'] === 26.75);
    }

    public function test_empty_dashboard_preserves_navigation(): void
    {
        $this->withSession($this->managerSession())->get(route('dashboard'))->assertOk()
            ->assertSee('Er zijn geen dashboardgegevens beschikbaar.')->assertSee(route('home'));
    }

    public function test_patient_does_not_see_practice_revenue(): void
    {
        $this->withSession(['ingelogde_gebruiker' => ['id' => 1, 'rol' => 'Patient']])
            ->get(route('dashboard'))->assertOk()->assertDontSee('Omzet uit betaalde facturen');
    }
}
