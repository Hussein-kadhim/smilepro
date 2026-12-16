<?php

namespace Tests\Feature;

use App\Models\BeschikbaarheidModel;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\ActsAsSeededUser;
use Tests\TestCase;

class BeschikbaarheidToevoegenTest extends TestCase
{
    use ActsAsSeededUser;
    use RefreshDatabase;

    public function test_happy_path_tandarts_kan_beschikbaarheid_toevoegen_formulier_openen(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        $response = $this->get(route('beschikbaarheid.create'));

        $response->assertStatus(200);
        $response->assertSee('Beschikbaarheid toevoegen');
        $response->assertSee('Nieuwe beschikbaarheid toevoegen');
        $response->assertSee('Dr. Peter Jansen');
        $response->assertSee('Beschikbaarheid opslaan');
    }

    public function test_happy_path_beschikbaarheid_toevoegen_slaat_een_keer_op_en_toont_direct_in_overzicht(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        $aantalVoor = DB::table('Beschikbaarheid')->count();

        $response = $this->post(route('beschikbaarheid.store'), [
            'medewerker_id' => 1,
            'datum' => '2026-11-27',
            'starttijd' => '08:30',
            'eindtijd' => '17:00',
            'is_beschikbaar' => '1',
            'behandelkamer' => 'Kamer 1',
            'opmerking' => 'Spreekuur ochtend en middag',
        ]);

        $response->assertRedirect(route('beschikbaarheid.index'));
        $response->assertSessionHas('actiesucces');

        $this->assertSame($aantalVoor + 1, DB::table('Beschikbaarheid')->count());
        $this->assertDatabaseHas('Beschikbaarheid', [
            'MedewerkerId' => 1,
            'Datum' => '2026-11-27',
            'Starttijd' => '08:30:00',
            'Eindtijd' => '17:00:00',
            'IsBeschikbaar' => 1,
            'IsActief' => 1,
            'Opmerking' => 'Kamer 1 – Spreekuur ochtend en middag',
        ]);

        $this->followRedirects($response)
            ->assertStatus(200)
            ->assertSee('Bevestiging')
            ->assertSee('27-11-2026')
            ->assertSee('08:30 – 17:00')
            ->assertSee('Kamer 1 – Spreekuur ochtend en middag');
    }

    public function test_unhappy_path_ontbrekende_of_ongeldige_gegevens_wordt_niet_opgeslagen_en_behoudt_invoer(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        $aantalVoor = DB::table('Beschikbaarheid')->count();

        $response = $this->from(route('beschikbaarheid.create'))->post(route('beschikbaarheid.store'), [
            'medewerker_id' => 1,
            'datum' => '',
            'starttijd' => '14:00',
            'eindtijd' => '12:00',
            'is_beschikbaar' => '1',
            'behandelkamer' => 'Kamer 2',
            'opmerking' => 'Middagspreekuur',
        ]);

        $response->assertRedirect(route('beschikbaarheid.create'));
        $response->assertSessionHasErrors(['datum', 'eindtijd']);
        $this->assertSame($aantalVoor, DB::table('Beschikbaarheid')->count());

        $this->assertSame('1', (string) session()->getOldInput('medewerker_id'));
        $this->assertSame('14:00', session()->getOldInput('starttijd'));
        $this->assertSame('Kamer 2', session()->getOldInput('behandelkamer'));
        $this->assertSame('Middagspreekuur', session()->getOldInput('opmerking'));
    }

    public function test_unhappy_path_overlappende_beschikbaarheid_wordt_niet_opgeslagen_en_behoudt_invoer(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        // Medewerker 1 (Dr. Peter Jansen) heeft al 2026-11-26 van 08:30:00 tot 17:00:00 in SmileProSeeder.
        $aantalVoor = DB::table('Beschikbaarheid')->count();

        $response = $this->post(route('beschikbaarheid.store'), [
            'medewerker_id' => 1,
            'datum' => '2026-11-26',
            'starttijd' => '10:00',
            'eindtijd' => '12:00',
            'is_beschikbaar' => '1',
            'opmerking' => 'Dubbel tijdvak',
        ]);

        $response->assertRedirect(route('beschikbaarheid.create'));
        $response->assertSessionHasErrors(['starttijd']);
        $this->assertSame($aantalVoor, DB::table('Beschikbaarheid')->count());
        $this->assertSame('2026-11-26', session()->getOldInput('datum'));
        $this->assertSame('Dubbel tijdvak', session()->getOldInput('opmerking'));
    }

    public function test_unhappy_path_databasefout_tijdens_opslaan_toont_foutmelding_en_behoudt_invoer(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        $aantalVoor = DB::table('Beschikbaarheid')->count();

        $this->mock(BeschikbaarheidModel::class, function ($mock): void {
            $mock->shouldReceive('getBehandelaren')
                ->once()
                ->andReturn(collect([(object) ['Id' => 1, 'Voornaam' => 'Dr. Peter', 'Achternaam' => 'Jansen', 'Functie' => 'Tandarts']]));
            $mock->shouldReceive('heeftOverlappendTijdvak')
                ->once()
                ->andReturn(false);
            $mock->shouldReceive('addBeschikbaarheid')
                ->once()
                ->andThrow(new Exception('Database niet bereikbaar'));
        });

        $response = $this->post(route('beschikbaarheid.store'), [
            'medewerker_id' => 1,
            'datum' => '2026-11-28',
            'starttijd' => '09:00',
            'eindtijd' => '13:00',
            'is_beschikbaar' => '1',
            'opmerking' => 'Ochtenddienst',
        ]);

        $response->assertRedirect(route('beschikbaarheid.create'));
        $response->assertSessionHas('actiefout');
        $this->assertSame($aantalVoor, DB::table('Beschikbaarheid')->count());
        $this->assertSame('2026-11-28', session()->getOldInput('datum'));
        $this->assertSame('Ochtenddienst', session()->getOldInput('opmerking'));
    }

    public function test_patient_en_tandartsassistent_mogen_geen_beschikbaarheid_toevoegen(): void
    {
        $this->seedAndLoginAsPatient();
        $this->get(route('beschikbaarheid.index'))->assertForbidden();
        $this->get(route('beschikbaarheid.create'))->assertForbidden();
        $this->post(route('beschikbaarheid.store'), [])->assertForbidden();

        $this->seedAndLoginAs('f.elamrani@smilepro.nl');
        $this->get(route('beschikbaarheid.index'))->assertOk();
        $this->get(route('beschikbaarheid.create'))->assertForbidden();
        $this->post(route('beschikbaarheid.store'), [])->assertForbidden();
    }

    public function test_happy_path_status_niet_beschikbaar_wordt_opgeslagen_en_getoond(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        $response = $this->post(route('beschikbaarheid.store'), [
            'medewerker_id' => 1,
            'datum' => '2026-11-29',
            'starttijd' => '13:00',
            'eindtijd' => '16:00',
            'is_beschikbaar' => '0',
            'opmerking' => 'Overleg',
        ]);

        $response->assertRedirect(route('beschikbaarheid.index'));
        $this->assertDatabaseHas('Beschikbaarheid', [
            'MedewerkerId' => 1,
            'Datum' => '2026-11-29',
            'IsBeschikbaar' => 0,
            'Opmerking' => 'Overleg',
        ]);

        $this->followRedirects($response)
            ->assertStatus(200)
            ->assertSee('Niet beschikbaar')
            ->assertSee('Overleg');
    }
}
