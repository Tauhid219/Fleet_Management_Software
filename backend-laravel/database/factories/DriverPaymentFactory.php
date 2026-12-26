<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\DriverPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DriverPayment> */
class DriverPaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'driver_id' => Driver::factory(),
            'trans_date' => '2026-12-01',
            'amount' => 1500,
        ];
    }
}
