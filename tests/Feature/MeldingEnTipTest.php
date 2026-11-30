<?php

namespace Tests\Feature;

use App\Models\MeldingEnTip;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Tests voor user story #1762 Meldingen, behandeling en tips overzicht.
 */
class MeldingEnTipTest extends TestCase
{
    use RefreshDatabase;

    private function patient(): Patient
    {
        return Patient::factory()->create();
    }

    public function test_happy_patient_ziet_eigen_meldingen_nieuwste_bovenaan(): void
    {
        $patient = $this->patient();
        $oud = MeldingEnTip::factory()->for($patient)->create(['titel' => 'Oud']);
        $oud->forceFill(['datum_aangemaakt' => now()->subDays(5)])->saveQuietly();
        MeldingEnTip::factory()->for($patient)->create(['titel' => 'Nieuw']);
        MeldingEnTip::factory()->create(['titel' => 'Van iemand anders']);

        $this->actingAs($patient->gebruiker)
            ->get('/meldingen')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('meldingen/index')
                ->has('meldingen', 2)
                ->where('meldingen.0.titel', 'Nieuw')
                ->where('meldingen.1.titel', 'Oud')
                ->where('fout', null));
    }

    public function test_happy_patient_filtert_op_type(): void
    {
        $patient = $this->patient();
        MeldingEnTip::factory()->for($patient)->create(['type' => 'Tip']);
        MeldingEnTip::factory()->for($patient)->create(['type' => 'Afspraakherinnering']);

        $this->actingAs($patient->gebruiker)
            ->get('/meldingen?type=Tip')
            ->assertInertia(fn (Assert $page) => $page
                ->has('meldingen', 1)
                ->where('meldingen.0.type', 'Tip')
                ->where('actiefType', 'Tip'));
    }

    public function test_happy_patient_markeert_melding_als_gelezen(): void
    {
        $patient = $this->patient();
        $melding = MeldingEnTip::factory()->for($patient)->create();

        $this->actingAs($patient->gebruiker)
            ->post("/meldingen/{$melding->id}/gelezen")
            ->assertRedirect();

        $this->assertTrue($melding->fresh()->is_gelezen);
    }

    public function test_unhappy_geen_meldingen_geeft_lege_lijst(): void
    {
        $patient = $this->patient();

        $this->actingAs($patient->gebruiker)
            ->get('/meldingen')
            ->assertInertia(fn (Assert $page) => $page->has('meldingen', 0)->where('fout', null));
    }

    public function test_unhappy_inactieve_melding_wordt_niet_getoond(): void
    {
        $patient = $this->patient();
        MeldingEnTip::factory()->for($patient)->create(['is_actief' => false]);

        $this->actingAs($patient->gebruiker)
            ->get('/meldingen')
            ->assertInertia(fn (Assert $page) => $page->has('meldingen', 0));
    }

    public function test_unhappy_onbekend_filter_toont_alles_met_melding(): void
    {
        $patient = $this->patient();
        MeldingEnTip::factory()->for($patient)->count(2)->create();

        $this->actingAs($patient->gebruiker)
            ->get('/meldingen?type=Onzin')
            ->assertInertia(fn (Assert $page) => $page
                ->has('meldingen', 2)
                ->where('actiefType', null)
                ->where('fout', 'Dit filter bestaat niet. Alle meldingen worden getoond.'));
    }

    public function test_unhappy_database_fout_toont_foutmelding(): void
    {
        $patient = $this->patient();
        Schema::drop('melding_en_tips');

        $this->actingAs($patient->gebruiker)
            ->get('/meldingen')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('meldingen', 0)
                ->where('fout', 'De meldingen kunnen nu niet worden geladen. Probeer het later opnieuw.'));
    }

    public function test_unhappy_account_zonder_patientgegevens(): void
    {
        $gebruiker = User::factory()->create(['rol' => 'Patient']);

        $this->actingAs($gebruiker)
            ->get('/meldingen')
            ->assertInertia(fn (Assert $page) => $page
                ->where('fout', 'Er zijn geen patiëntgegevens aan uw account gekoppeld. Neem contact op met de praktijk.'));
    }

    public function test_unhappy_patient_kan_melding_van_ander_niet_aanpassen(): void
    {
        $patient = $this->patient();
        $vreemd = MeldingEnTip::factory()->create();

        $this->actingAs($patient->gebruiker)
            ->post("/meldingen/{$vreemd->id}/gelezen")
            ->assertForbidden();

        $this->assertFalse($vreemd->fresh()->is_gelezen);
    }

    public function test_unhappy_medewerker_heeft_geen_toegang(): void
    {
        $this->actingAs(User::factory()->metRol('Tandarts')->create())
            ->get('/meldingen')
            ->assertForbidden();
    }

    public function test_unhappy_gast_wordt_naar_inloggen_gestuurd(): void
    {
        $this->get('/meldingen')->assertRedirect(route('login'));
    }
}
