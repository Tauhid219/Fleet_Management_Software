<?php

namespace Database\Factories;

use App\Models\VehicleType;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<VehicleType> */
class VehicleTypeFactory extends Factory
{
    public function definition(): array
    {
        return ['title' => fake()->unique()->word()];
    }
}
