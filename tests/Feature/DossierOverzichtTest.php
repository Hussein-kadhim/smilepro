<?php

namespace Tests\Feature;

use App\Models\DossierModel;
use Database\Seeders\SmileProSeeder;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DossierOverzichtTest extends TestCase
{
    use RefreshDatabase;

    public function test_happy_path_dossieroverzicht_tonen_met_beschikbare_gegevens(): void
    {
        $this->seed(SmileProSeeder::class);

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
}
