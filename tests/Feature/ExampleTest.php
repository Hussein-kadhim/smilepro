<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_public_homepage_and_laravel_login_link(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()->assertSee('Welkom bij SmilePro')->assertSee(route('login'))
            ->assertDontSee(route('afspraken.index'))->assertDontSee(route('dashboard'))
            ->assertDontSee(route('profile.edit'));
        $this->get(route('login'))->assertInertia(fn ($page) => $page->component('auth/login'));
    }

    public function test_signed_in_user_can_open_the_smilepro_homepage(): void
    {
        $user = User::factory()->create(['name' => 'Rayan']);

        $this->actingAs($user)->get(route('home'))->assertOk()
            ->assertSee('Welkom bij SmilePro')->assertSee('Mijn omgeving')->assertSee(route('dashboard'));
    }

    public function test_local_homepage_demo_can_show_both_scenarios(): void
    {
        $this->app->instance('env', 'local');
        Exceptions::fake();

        $this->get(route('home', ['demo' => 'happy']))->assertOk()
            ->assertSee('Toon unhappy')
            ->assertSee('<h3>Controle</h3>', escape: false)->assertDontSee('momenteel niet beschikbaar');

        $this->get(route('home', ['demo' => 'unhappy']))->assertOk()
            ->assertSee('momenteel niet beschikbaar')->assertSee(route('login'))
            ->assertDontSee('<h3>Controle</h3>', escape: false);
        Exceptions::assertReported(fn (QueryException $exception) => $exception->getConnectionName() === 'homepage_demo'
            && str_contains($exception->getMessage(), 'no such table'));

        $this->get(route('home'))->assertOk()->assertSee('<h3>Controle</h3>', escape: false);
    }

    public function test_homepage_demo_is_ignored_outside_local_environment(): void
    {
        $this->get(route('home', ['demo' => 'unhappy']))->assertOk()
            ->assertSee('<h3>Controle</h3>', escape: false)->assertDontSee('Toon unhappy');
    }

    public function test_database_demo_reports_handled_failures_on_the_other_sprint_pages(): void
    {
        $this->app->instance('env', 'local');
        Exceptions::fake();

        foreach (['login', 'register'] as $route) {
            $this->get(route($route, ['demo' => 'unhappy']))->assertOk()
                ->assertSee('Toon unhappy')->assertInertia(fn ($page) => $page->where('authDatabaseDemoFailed', true));
        }

        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard', ['demo' => 'unhappy']))->assertOk()
            ->assertInertia(fn ($page) => $page->where('gegevensOnbeschikbaar', true)->where('overzicht', null));
        $this->get(route('afspraken.index', ['demo' => 'unhappy']))->assertOk()
            ->assertInertia(fn ($page) => $page->where('databasefout', true)->has('afspraken', 0));

        Exceptions::assertReportedCount(4);
    }
}
