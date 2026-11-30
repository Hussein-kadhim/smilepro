<?php

namespace Tests\Feature;

use App\Models\PlanningModel;
use App\Models\User;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsSeededUser;
use Tests\TestCase;

class PlanningOverzichtTest extends TestCase
{
    use ActsAsSeededUser;
    use RefreshDatabase;

    public function test_happy_path_planningsoverzicht_tonen_met_beschikbare_gegevens(): void
    {
        $this->seedAndLoginAsManager();

        $response = $this->get('/planning');

        $response->assertStatus(200);
        $response->assertSee('Planningsoverzicht');
        $response->assertSee('Periodieke controle');
        $response->assertSee('Jan de Vries');
        $response->assertSee('Gepland');
        $response->assertSee('Geaccepteerd');
        $response->assertSee('Afgerond');
        $response->assertSee('Dr. Peter Jansen');
    }

    public function test_unhappy_path_planningsoverzicht_tonen_zonder_beschikbare_gegevens(): void
    {
        $this->actingAs(User::factory()->metRol('Praktijkmanager')->create());

        $this->mock(PlanningModel::class, function ($mock) {
            $mock->shouldReceive('getPlanningOverzicht')
                ->once()
                ->andThrow(new Exception('Database niet bereikbaar'));
        });

        $response = $this->get('/planning');

        $response->assertStatus(200);
        $response->assertSee('Foutmelding');
        $response->assertSee('De planningsgegevens zijn momenteel niet beschikbaar of tijdelijk niet bereikbaar.');
    }

    public function test_happy_path_geplande_afspraak_bevestigen(): void
    {
        $this->seedAndLoginAsManager();

        $response = $this->post('/planning/2/bevestigen');

        $response->assertRedirect(route('planning.index'));
        $response->assertSessionHas('actiesucces');
        $this->assertDatabaseHas('Afspraak', ['Id' => 2, 'Status' => 'Geaccepteerd']);
    }

    public function test_unhappy_path_afgeronde_afspraak_bevestigen_mislukt(): void
    {
        $this->seedAndLoginAsManager();

        $response = $this->post('/planning/3/bevestigen');

        $response->assertRedirect(route('planning.index'));
        $response->assertSessionHas('actiefout');

        $this->followRedirects($response)
            ->assertSee('Actie mislukt')
            ->assertSee('al afgerond');
    }

    public function test_patient_krijgt_geen_toegang_tot_planning(): void
    {
        $this->seedAndLoginAsPatient();

        $this->get('/planning')->assertForbidden();
    }
}
