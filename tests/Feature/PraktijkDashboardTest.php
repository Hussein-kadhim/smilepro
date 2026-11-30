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
            ->assertOk()->assertInertia(fn ($page) => $page->component('dashboard')
                ->where('overzicht.afspraken', 4)->where('overzicht.behandelingen', 1)
                ->where('overzicht.omzet', fn ($omzet) => (float) $omzet === 26.75));
    }

    public function test_empty_dashboard_preserves_navigation(): void
    {
        $this->withSession($this->managerSession())->get(route('dashboard'))->assertOk()
            ->assertInertia(fn ($page) => $page->component('dashboard')->where('overzicht', null));
    }

    public function test_patient_does_not_see_practice_revenue(): void
    {
        $this->withSession(['ingelogde_gebruiker' => ['id' => 1, 'rol' => 'Patient']])
            ->get(route('dashboard'))->assertOk()
            ->assertInertia(fn ($page) => $page->component('dashboard')->where('overzicht', null));
    }

    public function test_seeded_manager_can_see_practice_figures_after_fortify_login(): void
    {
        $this->seed(SmileProSeeder::class);
        $manager = DB::table('Gebruiker')->where('Email', 'm.vermeer@smilepro.nl')->value('Id');
        DB::table('Patient')->where('Id', 1)->update(['GebruikerId' => $manager]);

        $this->post(route('login.store'), [
            'email' => 'm.vermeer@smilepro.nl',
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->get(route('dashboard'))->assertOk()
            ->assertInertia(fn ($page) => $page->component('dashboard')->where('overzicht.afspraken', 4)
                ->has('recenteAfspraken', 1)->where('recenteAfspraken.0.Id', 1));
        $this->get(route('afspraken.index'))->assertOk()
            ->assertInertia(fn ($page) => $page->component('afspraken/index')
                ->has('afspraken', 1)->where('afspraken.0.Id', 1));
    }
}
