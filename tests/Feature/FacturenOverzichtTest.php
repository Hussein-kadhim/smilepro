<?php

namespace Tests\Feature;

use App\Models\FactuurModel;
use Database\Seeders\SmileProSeeder;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacturenOverzichtTest extends TestCase
{
    use RefreshDatabase;

    public function test_happy_path_facturenoverzicht_tonen_met_beschikbare_gegevens(): void
    {
        $this->seed(SmileProSeeder::class);

        $response = $this->get('/facturen');

        $response->assertStatus(200);
        $response->assertSee('Facturenoverzicht');
        $response->assertSee('F2026-001');
        $response->assertSee('F2026-002');
        $response->assertSee('F2026-003');
        $response->assertSee('Jan de Vries');
        $response->assertSee('Lisa Bakker');
        $response->assertSee('Betaald');
        $response->assertSee('Openstaand');
        $response->assertSee('Vervallen');
        $response->assertSee('Download');
    }

    public function test_unhappy_path_facturenoverzicht_tonen_zonder_beschikbare_gegevens(): void
    {
        $this->mock(FactuurModel::class, function ($mock) {
            $mock->shouldReceive('getFacturenOverzicht')
                ->once()
                ->andThrow(new Exception('Database niet bereikbaar'));
        });

        $response = $this->get('/facturen');

        $response->assertStatus(200);
        $response->assertSee('Foutmelding');
        $response->assertSee('De factuurgegevens zijn momenteel niet beschikbaar of tijdelijk niet bereikbaar.');
    }
}
