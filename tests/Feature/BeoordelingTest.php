<?php

namespace Tests\Feature;

use App\Models\Beoordeling;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Tests voor user story #1771 Beoordelingen en feedback overzicht.
 */
class BeoordelingTest extends TestCase
{
    use RefreshDatabase;

    private function medewerker(string $rol = 'Tandarts'): User
    {
        return User::factory()->metRol($rol)->create();
    }

    public function test_happy_medewerker_ziet_beoordelingen_met_gemiddelde_en_aantal(): void
    {
        $patient = Patient::factory()->create(['voornaam' => 'Sanne', 'achternaam' => 'de Vries']);
        $oud = Beoordeling::factory()->for($patient)->create(['score' => 4, 'feedback' => 'Oud']);
        $oud->forceFill(['datum_aangemaakt' => now()->subDays(3)])->saveQuietly();
        Beoordeling::factory()->for($patient)->create(['score' => 5, 'feedback' => 'Nieuw']);
        Beoordeling::factory()->create(['score' => 3]);

        $this->actingAs($this->medewerker())
            ->get('/beoordelingen')
            ->assertOk()
            ->assertSee('Beoordelingen en feedback')
            ->assertSee('Nieuw')
            ->assertSee('Sanne de Vries')
            ->assertSee('4');
    }

    public function test_happy_alle_medewerkersrollen_hebben_toegang(): void
    {
        foreach (User::MEDEWERKER_ROLLEN as $rol) {
            $this->actingAs($this->medewerker($rol))->get('/beoordelingen')->assertOk();
        }
    }

    public function test_unhappy_geen_beoordelingen_geeft_lege_status(): void
    {
        $this->actingAs($this->medewerker())
            ->get('/beoordelingen')
            ->assertOk()
            ->assertSee('Er zijn nog geen beoordelingen ontvangen.');
    }

    public function test_unhappy_inactieve_beoordeling_telt_niet_mee(): void
    {
        Beoordeling::factory()->create(['score' => 1, 'is_actief' => false]);
        Beoordeling::factory()->create(['score' => 5]);

        $this->actingAs($this->medewerker())
            ->get('/beoordelingen')
            ->assertOk()
            ->assertSee('5');
    }

    public function test_unhappy_database_fout_toont_foutmelding(): void
    {
        Schema::drop('beoordelingen');

        $this->actingAs($this->medewerker())
            ->get('/beoordelingen')
            ->assertOk()
            ->assertSee('De beoordelingen kunnen nu niet worden geladen. Probeer het later opnieuw.');
    }

    public function test_unhappy_patient_heeft_geen_toegang(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'Patient']))
            ->get('/beoordelingen')
            ->assertForbidden();
    }

    public function test_unhappy_gast_wordt_naar_inloggen_gestuurd(): void
    {
        $this->get('/beoordelingen')->assertRedirect(route('login'));
    }
}
