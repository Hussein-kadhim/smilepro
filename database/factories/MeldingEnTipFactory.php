<?php

namespace Database\Factories;

use App\Models\MeldingEnTip;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MeldingEnTip>
 */
class MeldingEnTipFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'titel' => fake()->sentence(4),
            'bericht' => fake()->text(200),
            'type' => fake()->randomElement(MeldingEnTip::TYPES),
            'is_gelezen' => false,
            'is_actief' => true,
        ];
    }
}
