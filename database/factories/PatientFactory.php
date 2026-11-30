<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'gebruiker_id' => User::factory(),
            'patientnummer' => 'P'.fake()->unique()->numerify('######'),
            'voornaam' => fake()->firstName(),
            'achternaam' => fake()->lastName(),
            'geboortedatum' => fake()->date('Y-m-d', '-18 years'),
            'telefoonnummer' => '06'.fake()->numerify('########'),
            'email' => fake()->safeEmail(),
            'adres' => fake()->streetAddress(),
            'is_actief' => true,
        ];
    }
}
