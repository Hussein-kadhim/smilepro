<?php

namespace Tests\Feature;

use App\Models\DossierModel;
use App\Models\User;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsSeededUser;
use Tests\TestCase;

class DossierOverzichtTest extends TestCase
{
    use ActsAsSeededUser;
    use RefreshDatabase;

    public function test_happy_path_dossieroverzicht_tonen_met_beschikbare_gegevens(): void
    {
        $this->seedAndLoginAsManager();

        $response = $this->get('/dossier');

        $response->assertStatus(200);
        $response->assertSee('Dossieroverzicht');
        $response->assertSee('Jan de Vries');
        $response->assertSee('PAT-2026-001');
        $response->assertSee('Penicilline');
        $response->assertSee('Lisa Bakker');
        $response->assertSee('PAT-2026-002');
        $response->assertSee('Ahmed El Idrissi');
        $response->assertSee('PAT-2026-003');
        $response->assertSee('Latex');
    }

    public function test_unhappy_path_dossieroverzicht_tonen_zonder_beschikbare_gegevens(): void
    {
        $this->actingAs(User::factory()->metRol('Praktijkmanager')->create());

        $this->mock(DossierModel::class, function ($mock) {
            $mock->shouldReceive('getDossierOverzicht')
                ->once()
                ->andThrow(new Exception('Database niet bereikbaar'));
        });

        $response = $this->get('/dossier');

        $response->assertStatus(200);
        $response->assertSee('Foutmelding');
        $response->assertSee('De dossiergegevens zijn momenteel niet beschikbaar of tijdelijk niet bereikbaar.');
    }

    public function test_patient_krijgt_geen_toegang_tot_dossier(): void
    {
        $this->seedAndLoginAsPatient();

        $this->get('/dossier')->assertForbidden();
    }
}
