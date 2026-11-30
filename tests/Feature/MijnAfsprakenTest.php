<?php

namespace Tests\Feature;

use Database\Seeders\SmileProSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MijnAfsprakenTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_only_sees_own_appointment_status(): void
    {
        $this->seed(SmileProSeeder::class);
        $patient = DB::table('Patient')->where('Id', 1)->first();
        DB::table('Afspraak')->where('Id', 1)->update(['Status' => 'Bevestigd']);
        DB::table('Afspraak')->where('Id', 2)->update(['Status' => 'Andere afspraak']);

        $this->withSession(['ingelogde_gebruiker' => ['id' => $patient->GebruikerId, 'rol' => 'Patient']])
            ->get(route('afspraken.index'))->assertOk()
            ->assertInertia(fn ($page) => $page->component('afspraken/index')
                ->has('afspraken', 1)->where('afspraken.0.Status', 'Bevestigd'));
    }

    public function test_patient_can_navigate_when_there_are_no_appointments(): void
    {
        $this->seed(SmileProSeeder::class);
        $patient = DB::table('Patient')->where('Id', 1)->first();
        DB::table('Afspraak')->where('PatientId', $patient->Id)->update(['IsActief' => false]);

        $this->withSession(['ingelogde_gebruiker' => ['id' => $patient->GebruikerId, 'rol' => 'Patient']])
            ->get(route('afspraken.index'))->assertOk()
            ->assertInertia(fn ($page) => $page->component('afspraken/index')->has('afspraken', 0));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('afspraken.index'))->assertRedirect(route('login'));
    }

    public function test_patient_can_open_own_appointments_after_fortify_login(): void
    {
        $this->seed(SmileProSeeder::class);

        $this->post(route('login.store'), [
            'email' => 'jan.devries@gmail.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->get(route('dashboard'))->assertOk()->assertInertia(fn ($page) => $page
            ->component('dashboard')->where('overzicht', null)
            ->has('recenteAfspraken', 1)->where('recenteAfspraken.0.Status', 'Geaccepteerd'));

        $this->get(route('afspraken.index'))->assertOk()
            ->assertInertia(fn ($page) => $page->component('afspraken/index')
                ->has('afspraken', 1)->where('afspraken.0.Status', 'Geaccepteerd'));
    }
}
