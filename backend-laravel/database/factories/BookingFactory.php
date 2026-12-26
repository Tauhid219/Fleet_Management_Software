<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Enums\BookingType;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Booking> */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'vehicle_id' => Vehicle::factory(),
            'type' => BookingType::Single,
            'start_location' => 'Dhaka',
            'end_location' => 'Khulna',
            'start_date' => '2027-01-10 09:00',
            'end_date' => '2027-01-12 18:00',
            'approx_km' => 250,
            'amount' => 10000,
            'status' => BookingStatus::YetToStart,
        ];
    }
}
