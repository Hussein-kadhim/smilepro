<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RolMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Route::middleware(['web', 'auth', 'rol:Tandarts'])->get('/test-rol', fn () => 'ok');
    }

    public function test_gebruiker_met_juiste_rol_krijgt_toegang(): void
    {
        $this->actingAs(User::factory()->metRol('Tandarts')->create())
            ->get('/test-rol')->assertOk();
    }

    public function test_gebruiker_met_andere_rol_krijgt_403(): void
    {
        $this->actingAs(User::factory()->create(['rol' => 'Patient']))
            ->get('/test-rol')->assertForbidden();
    }

    public function test_inactieve_gebruiker_krijgt_403(): void
    {
        $this->actingAs(User::factory()->metRol('Tandarts')->create(['is_actief' => false]))
            ->get('/test-rol')->assertForbidden();
    }
}
