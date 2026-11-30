<?php

namespace Tests\Feature;

use App\Models\AvgToestemming;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Tests voor user story #1809 AVG privacyregels en rechten overzicht.
 */
class PrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_happy_patient_ziet_gegevens_rechten_en_eigen_toestemming(): void
    {
        $patient = Patient::factory()->create();
        AvgToestemming::factory()->for($patient)->create([
            'toestemming_gegevensverwerking' => true,
            'toestemming_communicatie' => false,
        ]);
        AvgToestemming::factory()->create(['toestemming_communicatie' => true]); // andere patiënt

        $this->actingAs($patient->gebruiker)
            ->get('/privacy')
            ->assertOk()
            ->assertSee('Persoonsgegevens')
            ->assertSee('Recht op inzage')
            ->assertSee('Gegevensverwerking')
            ->assertSee('Nee');
    }

    public function test_happy_nieuwste_toestemming_telt(): void
    {
        $patient = Patient::factory()->create();
        AvgToestemming::factory()->for($patient)->create(['toestemming_communicatie' => false, 'datum_akkoord' => now()->subYear()]);
        AvgToestemming::factory()->for($patient)->create(['toestemming_communicatie' => true, 'datum_akkoord' => now()->subDay()]);

        $this->actingAs($patient->gebruiker)
            ->get('/privacy')
            ->assertOk()
            ->assertSee('Ja');
    }

    public function test_unhappy_geen_toestemming_vastgelegd(): void
    {
        $patient = Patient::factory()->create();

        $this->actingAs($patient->gebruiker)
            ->get('/privacy')
            ->assertOk()
            ->assertSee('U heeft nog geen toestemming vastgelegd.')
            ->assertSee('Recht op inzage');
    }

    public function test_unhappy_ingetrokken_toestemming_wordt_niet_getoond(): void
    {
        $patient = Patient::factory()->create();
        AvgToestemming::factory()->for($patient)->create(['is_actief' => false]);

        $this->actingAs($patient->gebruiker)
            ->get('/privacy')
            ->assertOk()
            ->assertSee('U heeft nog geen toestemming vastgelegd.');
    }

    public function test_unhappy_database_fout_toont_foutmelding(): void
    {
        $patient = Patient::factory()->create();
        Schema::drop('avg_toestemmingen');

        $this->actingAs($patient->gebruiker)
            ->get('/privacy')
            ->assertOk()
            ->assertSee('Uw toestemming kan nu niet worden geladen. Probeer het later opnieuw.');
    }

    public function test_unhappy_account_zonder_patientgegevens(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'Patient']))
            ->get('/privacy')
            ->assertOk()
            ->assertSee('Er zijn geen patiëntgegevens aan uw account gekoppeld. Neem contact op met de praktijk.');
    }

    public function test_unhappy_medewerker_heeft_geen_toegang(): void
    {
        $this->actingAs(User::factory()->metRol('Tandarts')->create())
            ->get('/privacy')
            ->assertForbidden();
    }

    public function test_unhappy_gast_wordt_naar_inloggen_gestuurd(): void
    {
        $this->get('/privacy')->assertRedirect(route('login'));
    }
}
