<?php

namespace Tests\Feature;

use App\Models\FactuurModel;
use App\Models\User;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\ActsAsSeededUser;
use Tests\TestCase;

class FacturenOverzichtTest extends TestCase
{
    use ActsAsSeededUser;
    use RefreshDatabase;

    public function test_happy_path_facturenoverzicht_tonen_met_beschikbare_gegevens(): void
    {
        $this->seedAndLoginAsManager();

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
        $this->actingAs(User::factory()->metRol('Praktijkmanager')->create());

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

    public function test_happy_path_download_van_betaalde_factuur_werkt(): void
    {
        $this->seedAndLoginAsManager();

        $response = $this->get('/facturen/1/download');

        $response->assertOk();
        $response->assertHeader('content-disposition');
        $response->assertSee('F2026-001');
    }

    public function test_unhappy_path_download_van_vervallen_factuur_mislukt(): void
    {
        $this->seedAndLoginAsManager();

        $response = $this->get('/facturen/3/download');

        $response->assertRedirect(route('factuur.index'));
        $response->assertSessionHas('actiefout');

        $this->followRedirects($response)
            ->assertSee('Actie mislukt')
            ->assertSee('F2026-003')
            ->assertSee('vervallen');
    }

    public function test_patient_krijgt_geen_toegang_tot_facturen(): void
    {
        $this->seedAndLoginAsPatient();

        $this->get('/facturen')->assertForbidden();
    }
}
