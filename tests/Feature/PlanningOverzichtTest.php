<?php

namespace Tests\Feature;

use App\Models\PlanningModel;
use Database\Seeders\SmileProSeeder;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanningOverzichtTest extends TestCase
{
    use RefreshDatabase;

    public function test_happy_path_planningsoverzicht_tonen_met_beschikbare_gegevens(): void
    {
        $this->seed(SmileProSeeder::class);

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
}
