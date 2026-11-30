<?php

namespace Tests\Feature;

use App\Models\AgendaModel;
use Database\Seeders\SmileProSeeder;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaOverzichtTest extends TestCase
{
    use RefreshDatabase;

    public function test_happy_path_agendaoverzicht_tonen_met_beschikbare_gegevens(): void
    {
        $this->seed(SmileProSeeder::class);

        $response = $this->get('/agenda');

        $response->assertStatus(200);
        $response->assertSee('Agendaoverzicht');
        $response->assertSee('Periodieke controle');
        $response->assertSee('Dr. Peter Jansen');
        $response->assertSee('Jan de Vries');
        $response->assertSee('PAT-2026-001');
        $response->assertSee('Gebitsreiniging');
        $response->assertSee('Sanne de Groot');
        $response->assertSee('Lisa Bakker');
        $response->assertSee('Wortelkanaalbehandeling');
        $response->assertSee('Dr. Karim Bennani');
        $response->assertSee('Ahmed El Idrissi');
    }

    public function test_unhappy_path_agendaoverzicht_tonen_zonder_beschikbare_gegevens(): void
    {
        $this->mock(AgendaModel::class, function ($mock) {
            $mock->shouldReceive('getAgendaOverzicht')
                ->once()
                ->andThrow(new Exception('Database niet bereikbaar'));
        });

        $response = $this->get('/agenda');

        $response->assertStatus(200);
        $response->assertSee('Foutmelding');
        $response->assertSee('De agendagegevens zijn momenteel niet beschikbaar of tijdelijk niet bereikbaar.');
    }
}
