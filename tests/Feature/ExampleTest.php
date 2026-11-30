<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_the_laravel_login(): void
    {
        $response = $this->get(route('home'));

        $response->assertRedirect(route('login'));
        $this->get(route('login'))->assertInertia(fn ($page) => $page->component('auth/login'));
    }

    public function test_signed_in_user_can_open_the_smilepro_homepage(): void
    {
        $user = User::factory()->create(['name' => 'Rayan']);

        $this->actingAs($user)->get(route('home'))->assertOk()
            ->assertSee('Welkom, Rayan.')->assertSee(route('dashboard'));
    }
}
