<?php

namespace Tests\Feature;

use App\Models\PatientModel;
use App\Models\User;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsSeededUser;
use Tests\TestCase;

class PatientenOverzichtTest extends TestCase
{
    use ActsAsSeededUser;
    use RefreshDatabase;

    public function test_happy_path_patientenoverzicht_tonen_met_beschikbare_gegevens(): void
    {
        $this->seedAndLoginAsManager();

        $response = $this->get('/patienten');

        $response->assertStatus(200);
        $response->assertSee('Patiëntenoverzicht');
        $response->assertSee('PAT-2026-001');
        $response->assertSee('Jan de Vries');
        $response->assertSee('Lisa Bakker');
        $response->assertSee('Openen');
    }

    public function test_happy_path_patient_detail_tonen(): void
    {
        $this->seedAndLoginAsManager();

        $response = $this->get('/patienten/1');

        $response->assertStatus(200);
        $response->assertSee('Patiëntgegevens');
        $response->assertSee('Jan de Vries');
        $response->assertSee('PAT-2026-001');
        $response->assertSee('Open dossier');
    }

    public function test_unhappy_path_patientenoverzicht_tonen_zonder_beschikbare_gegevens(): void
    {
        $this->actingAs(User::factory()->metRol('Praktijkmanager')->create());

        $this->mock(PatientModel::class, function ($mock) {
            $mock->shouldReceive('getAllPatienten')
                ->once()
                ->andThrow(new Exception('Database niet bereikbaar'));
        });

        $response = $this->get('/patienten');

        $response->assertStatus(200);
        $response->assertSee('Foutmelding');
        $response->assertSee('Er kan momenteel geen verbinding worden gemaakt met de patiëntgegevens.');
    }

    public function test_unhappy_path_openen_zonder_communicatietoestemming_mislukt(): void
    {
        $this->seedAndLoginAsManager();

        $response = $this->get('/patienten/3');

        $response->assertRedirect(route('patient.index'));
        $response->assertSessionHas('actiefout');

        $this->followRedirects($response)
            ->assertSee('Actie mislukt')
            ->assertSee('Ahmed El Idrissi')
            ->assertSee('geen toestemming voor communicatie');
    }

    public function test_patient_krijgt_geen_toegang_tot_patientenoverzicht(): void
    {
        $this->seedAndLoginAsPatient();

        $this->get('/patienten')->assertForbidden();
    }
}
