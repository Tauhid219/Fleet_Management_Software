<?php

namespace Database\Factories;

use App\Enums\MaintenanceStatus;
use App\Models\Maintenance;
use App\Models\Vehicle;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Maintenance> */
class MaintenanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vehicle_id' => Vehicle::factory(),
            'vendor_id' => Vendor::factory(),
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-12',
            'details' => 'Service',
            'cost' => 5000,
            'status' => MaintenanceStatus::Planned,
        ];
    }
}
