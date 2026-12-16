<?php

namespace Tests\Feature;

use App\Models\BehandelingModel;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\ActsAsSeededUser;
use Tests\TestCase;

class BehandelingToevoegenTest extends TestCase
{
    use ActsAsSeededUser;
    use RefreshDatabase;

    public function test_happy_path_tandarts_kan_behandeling_toevoegen_formulier_openen(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        $response = $this->get(route('behandeling.create'));

        $response->assertStatus(200);
        $response->assertSee('Behandeling toevoegen');
        $response->assertSee('Nieuwe behandeling toevoegen');
        $response->assertSee('Jan de Vries (PAT-2026-001)');
        $response->assertSee('Dr. Peter Jansen (Tandarts)');
        $response->assertSee('Vulling composiet (V93)');
        $response->assertSee('Behandeling opslaan');
    }

    public function test_happy_path_behandeling_toevoegen_slaat_een_keer_op_en_toont_direct_in_dossier(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        $aantalVoor = DB::table('Afspraak')->count();

        $response = $this->post(route('behandeling.store'), [
            'patient_id' => 1,
            'medewerker_id' => 1,
            'behandeling_id' => 3,
            'datum' => '2026-11-27',
            'starttijd' => '10:30',
            'eindtijd' => '11:15',
            'status' => 'Afgerond',
            'tandstatus' => 'Composietvulling geplaatst',
            'opmerking' => 'Vulling composiet aangebracht op element 16, occlusie gecontroleerd.',
        ]);

        $response->assertRedirect(route('dossier.index'));
        $response->assertSessionHas('actiesucces');

        $this->assertSame($aantalVoor + 1, DB::table('Afspraak')->count());
        $this->assertDatabaseHas('Afspraak', [
            'PatientId' => 1,
            'MedewerkerId' => 1,
            'BehandelingId' => 3,
            'Datum' => '2026-11-27',
            'Starttijd' => '10:30:00',
            'Eindtijd' => '11:15:00',
            'Status' => 'Afgerond',
            'IsActief' => 1,
            'Opmerking' => 'Vulling composiet aangebracht op element 16, occlusie gecontroleerd.',
        ]);
        $this->assertDatabaseHas('MedischDossier', [
            'PatientId' => 1,
            'Tandstatus' => 'Composietvulling geplaatst',
        ]);

        $this->followRedirects($response)
            ->assertStatus(200)
            ->assertSee('Bevestiging')
            ->assertSee('Vulling composiet')
            ->assertSee('27-11-2026')
            ->assertSee('Composietvulling geplaatst');
    }

    public function test_unhappy_path_ontbrekende_of_ongeldige_gegevens_wordt_niet_opgeslagen_en_behoudt_invoer(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        $aantalVoor = DB::table('Afspraak')->count();

        $response = $this->from(route('behandeling.create'))->post(route('behandeling.store'), [
            'patient_id' => 1,
            'medewerker_id' => 1,
            'behandeling_id' => '',
            'datum' => '',
            'starttijd' => '14:00',
            'eindtijd' => '13:00',
            'status' => 'Afgerond',
            'tandstatus' => 'Gaaf gebit',
            'opmerking' => 'Testopmerking behouden',
        ]);

        $response->assertRedirect(route('behandeling.create'));
        $response->assertSessionHasErrors(['behandeling_id', 'datum', 'eindtijd']);
        $this->assertSame($aantalVoor, DB::table('Afspraak')->count());

        $this->assertSame('1', (string) session()->getOldInput('patient_id'));
        $this->assertSame('14:00', session()->getOldInput('starttijd'));
        $this->assertSame('Gaaf gebit', session()->getOldInput('tandstatus'));
        $this->assertSame('Testopmerking behouden', session()->getOldInput('opmerking'));
    }

    public function test_unhappy_path_dubbele_of_overlappende_behandeling_wordt_niet_opgeslagen_en_behoudt_invoer(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        // Patient 1 (Jan de Vries) heeft al een afspraak op 2026-11-26 van 09:00:00 tot 09:20:00 in SmileProSeeder.
        $aantalVoor = DB::table('Afspraak')->count();

        $response = $this->post(route('behandeling.store'), [
            'patient_id' => 1,
            'medewerker_id' => 1,
            'behandeling_id' => 3,
            'datum' => '2026-11-26',
            'starttijd' => '09:05',
            'eindtijd' => '09:50',
            'status' => 'Afgerond',
            'opmerking' => 'Overlappende behandeling',
        ]);

        $response->assertRedirect(route('behandeling.create'));
        $response->assertSessionHasErrors(['starttijd']);
        $this->assertSame($aantalVoor, DB::table('Afspraak')->count());
        $this->assertSame('2026-11-26', session()->getOldInput('datum'));
        $this->assertSame('Overlappende behandeling', session()->getOldInput('opmerking'));
    }

    public function test_unhappy_path_databasefout_tijdens_opslaan_toont_foutmelding_en_behoudt_invoer(): void
    {
        $this->seedAndLoginAs('p.jansen@smilepro.nl');

        $aantalVoor = DB::table('Afspraak')->count();

        $this->mock(BehandelingModel::class, function ($mock): void {
            $mock->shouldReceive('getPatientDossiers')
                ->once()
                ->andReturn(collect([(object) ['PatientId' => 1, 'Voornaam' => 'Jan', 'Achternaam' => 'de Vries', 'Patientnummer' => 'PAT-2026-001']]));
            $mock->shouldReceive('getBehandelaren')
                ->once()
                ->andReturn(collect([(object) ['Id' => 1, 'Voornaam' => 'Dr. Peter', 'Achternaam' => 'Jansen', 'Functie' => 'Tandarts']]));
            $mock->shouldReceive('getBehandelingen')
                ->once()
                ->andReturn(collect([(object) ['Id' => 3, 'Code' => 'V93', 'Naam' => 'Vulling composiet', 'DuurMinuten' => 45]]));
            $mock->shouldReceive('heeftDubbeleBehandeling')
                ->once()
                ->andReturn(false);
            $mock->shouldReceive('addBehandeling')
                ->once()
                ->andThrow(new Exception('Database niet bereikbaar'));
        });

        $response = $this->post(route('behandeling.store'), [
            'patient_id' => 1,
            'medewerker_id' => 1,
            'behandeling_id' => 3,
            'datum' => '2026-11-28',
            'starttijd' => '10:30',
            'eindtijd' => '11:15',
            'status' => 'Afgerond',
            'opmerking' => 'Databasefout test',
        ]);

        $response->assertRedirect(route('behandeling.create'));
        $response->assertSessionHas('actiefout');
        $this->assertSame($aantalVoor, DB::table('Afspraak')->count());
        $this->assertSame('2026-11-28', session()->getOldInput('datum'));
        $this->assertSame('Databasefout test', session()->getOldInput('opmerking'));
    }

    public function test_patient_en_tandartsassistent_mogen_geen_behandeling_toevoegen(): void
    {
        $this->seedAndLoginAsPatient();
        $this->get(route('behandeling.create'))->assertForbidden();
        $this->post(route('behandeling.store'), [])->assertForbidden();

        $this->seedAndLoginAs('f.elamrani@smilepro.nl');
        $this->get(route('dossier.index'))->assertOk();
        $this->get(route('behandeling.create'))->assertForbidden();
        $this->post(route('behandeling.store'), [])->assertForbidden();
    }
}
