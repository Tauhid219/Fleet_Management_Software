<?php

namespace Database\Factories;

use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Vehicle> */
class VehicleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vehicle_type_id' => VehicleType::factory(),
            'name' => fake()->word(),
            'registration_no' => fake()->unique()->numerify('DHA-######'),
            'model' => fake()->year(),
            'chassis_no' => fake()->unique()->numerify('CH########'),
            'manufacturer' => fake()->company(),
            'color' => fake()->colorName(),
            'expire_date' => '2030-01-31',
        ];
    }
}
