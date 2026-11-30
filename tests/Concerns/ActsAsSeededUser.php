<?php

namespace Tests\Concerns;

use App\Models\User;
use Database\Seeders\SmileProSeeder;

trait ActsAsSeededUser
{
    protected function seedAndLoginAs(string $email): User
    {
        $this->seed(SmileProSeeder::class);

        $user = User::query()->where('email', $email)->firstOrFail();
        $this->actingAs($user);

        return $user;
    }

    protected function seedAndLoginAsManager(): User
    {
        return $this->seedAndLoginAs('m.vermeer@smilepro.nl');
    }

    protected function seedAndLoginAsPatient(): User
    {
        return $this->seedAndLoginAs('jan.devries@gmail.com');
    }
}
