<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
