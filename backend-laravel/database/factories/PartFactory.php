<?php

namespace Database\Factories;

use App\Enums\ActiveStatus;
use App\Models\Part;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Part> */
class PartFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'status' => ActiveStatus::Active,
        ];
    }
}
