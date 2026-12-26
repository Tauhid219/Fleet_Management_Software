<?php

namespace Database\Factories;

use App\Enums\ActiveStatus;
use App\Enums\UserRole;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Driver> */
class DriverFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => UserRole::Driver]),
            'phone' => fake()->numerify('017########'),
            'license_no' => fake()->unique()->numerify('DL########'),
            'license_expire_date' => '2030-01-31',
            'status' => ActiveStatus::Active,
        ];
    }
}
