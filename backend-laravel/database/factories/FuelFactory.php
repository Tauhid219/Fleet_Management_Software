<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\Fuel;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Fuel> */
class FuelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vehicle_id' => Vehicle::factory(),
            'driver_id' => Driver::factory(),
            'fill_date' => '2026-12-10',
            'qty' => 40,
            'odometer' => 1000,
            'amount' => 5000,
        ];
    }
}
