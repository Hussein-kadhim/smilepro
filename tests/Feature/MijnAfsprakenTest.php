<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\SmileProSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\ActsAsSeededUser;
use Tests\TestCase;

class MijnAfsprakenTest extends TestCase
{
    use ActsAsSeededUser;
    use RefreshDatabase;

    public function test_patient_only_sees_own_appointment_status(): void
    {
        $this->seedAndLoginAsPatient();
        DB::table('Afspraak')->where('Id', 1)->update(['Status' => 'Bevestigd']);
        DB::table('Afspraak')->where('Id', 2)->update(['Status' => 'Andere afspraak']);

        $this->get(route('afspraken.index'))->assertOk()
            ->assertSee('Mijn afspraken')
            ->assertSee('Bevestigd')
            ->assertDontSee('Andere afspraak');
    }

    public function test_patient_can_navigate_when_there_are_no_appointments(): void
    {
        $user = $this->seedAndLoginAsPatient();
        $patient = DB::table('Patient')->where('GebruikerId', $user->practice_account_id)->first();
        DB::table('Afspraak')->where('PatientId', $patient->Id)->update(['IsActief' => false]);

        $this->get(route('afspraken.index'))->assertOk()
            ->assertSee('Er zijn geen afspraken beschikbaar.');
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

        $this->get(route('dashboard'))->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Geaccepteerd');

        $this->get(route('afspraken.index'))->assertOk()
            ->assertSee('Mijn afspraken')
            ->assertSee('Geaccepteerd');
    }

    public function test_medewerker_krijgt_geen_toegang_tot_mijn_afspraken(): void
    {
        $this->seedAndLoginAsManager();

        $this->get(route('afspraken.index'))->assertForbidden();
    }
}
