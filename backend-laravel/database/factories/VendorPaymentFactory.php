<?php

namespace Database\Factories;

use App\Models\Maintenance;
use App\Models\VendorPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<VendorPayment> */
class VendorPaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'maintenance_id' => Maintenance::factory(),
            'vendor_id' => fn (array $attributes) => Maintenance::find($attributes['maintenance_id'])->vendor_id,
            'paid_amount' => 1000,
            'payment_date' => '2026-12-01',
        ];
    }
}
