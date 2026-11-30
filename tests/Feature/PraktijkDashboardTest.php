<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\SmileProSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\ActsAsSeededUser;
use Tests\TestCase;

class PraktijkDashboardTest extends TestCase
{
    use ActsAsSeededUser;
    use RefreshDatabase;

    public function test_manager_sees_aggregates_of_appointments_treatments_and_paid_invoices(): void
    {
        $this->seedAndLoginAsManager();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Afspraken')
            ->assertSee('4')
            ->assertSee('Afgeronde behandelingen')
            ->assertSee('26,75');
    }

    public function test_empty_dashboard_preserves_navigation(): void
    {
        $this->actingAs(User::factory()->metRol('Praktijkmanager')->create());

        $this->get(route('dashboard'))->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Planningsoverzicht')
            ->assertSee('Facturenoverzicht');
    }

    public function test_patient_does_not_see_practice_revenue(): void
    {
        $this->seedAndLoginAsPatient();

        $this->get(route('dashboard'))->assertOk()
            ->assertDontSee('Omzet uit betaalde facturen')
            ->assertSee('Mijn afspraken')
            ->assertDontSee('Agendaoverzicht');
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
            ->assertSee('Afspraken')
            ->assertSee('4');
    }
}
