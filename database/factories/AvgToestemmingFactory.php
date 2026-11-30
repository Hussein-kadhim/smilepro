<?php

namespace Database\Factories;

use App\Models\AvgToestemming;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AvgToestemming>
 */
class AvgToestemmingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'toestemming_gegevensverwerking' => true,
            'toestemming_communicatie' => fake()->boolean(),
            'datum_akkoord' => now()->subDays(fake()->numberBetween(1, 300)),
            'is_actief' => true,
        ];
    }
}
