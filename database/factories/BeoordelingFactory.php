<?php

namespace Database\Factories;

use App\Models\Beoordeling;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Beoordeling>
 */
class BeoordelingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'score' => fake()->numberBetween(1, 5),
            'feedback' => fake()->optional()->text(200),
            'is_actief' => true,
        ];
    }
}
