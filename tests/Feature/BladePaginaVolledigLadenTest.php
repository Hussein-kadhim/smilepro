<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BladePaginaVolledigLadenTest extends TestCase
{
    use RefreshDatabase;

    public function test_blade_pagina_via_inertia_wordt_volledig_geladen_in_plaats_van_in_een_foutvenster(): void
    {
        $patient = User::factory()->create(['rol' => 'Patient']);

        $this->actingAs($patient)
            ->get('/dashboard', ['X-Inertia' => 'true'])
            ->assertStatus(409)
            ->assertHeader('X-Inertia-Location', url('/dashboard'));
    }

    public function test_blade_pagina_zonder_inertia_blijft_gewoon_werken(): void
    {
        $patient = User::factory()->create(['rol' => 'Patient']);

        $this->actingAs($patient)
            ->get('/dashboard')
            ->assertOk();
    }

    public function test_inertia_pagina_via_inertia_blijft_gewoon_werken(): void
    {
        $patient = User::factory()->create(['rol' => 'Patient']);

        $versie = app(HandleInertiaRequests::class)->version(request());

        $this->actingAs($patient)
            ->get(route('privacy.index'), ['X-Inertia' => 'true', 'X-Inertia-Version' => (string) $versie])
            ->assertOk()
            ->assertHeader('X-Inertia', 'true');
    }
}
