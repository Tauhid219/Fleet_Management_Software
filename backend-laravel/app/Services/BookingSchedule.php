<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Driver;
use App\Models\Maintenance;
use App\Models\Vehicle;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Keeps a vehicle or driver from being in two places at once. */
class BookingSchedule
{
    /**
     * @param  array<string, mixed>  $data  validated input
     *
     * @throws ValidationException when the vehicle or driver is busy
     */
    public function save(Booking $booking, array $data): void
    {
        DB::transaction(function () use ($booking, $data) {
            // Two requests for the same vehicle or driver wait for each other here,
            // so the second one sees the booking of the first. These locks have to
            // come before any other query: MariaDB fixes what a transaction can see
            // at its first plain read.
            Vehicle::whereKey($data['vehicle_id'])->lockForUpdate()->first();
            Driver::whereKey($data['driver_id'] ?? $booking->driver_id)->lockForUpdate()->first();
            $booking->lockAndFill($data);

            if ($booking->status !== BookingStatus::Cancelled) {
                $this->assertFree($booking);
            }
            $booking->save();
        });
    }

    /** @return Builder<Vehicle> */
    public function freeVehicles(CarbonInterface $start, CarbonInterface $end, ?int $exceptBooking = null): Builder
    {
        return Vehicle::query()
            ->whereDoesntHave('bookings', fn ($query) => $query->occupying($start, $end)->whereKeyNot($exceptBooking ?? 0))
            ->whereDoesntHave('maintenances', fn ($query) => $query->occupying($start, $end));
    }

    /** @return Builder<Driver> */
    public function freeDrivers(CarbonInterface $start, CarbonInterface $end, ?int $exceptBooking = null): Builder
    {
        return Driver::query()
            ->whereDoesntHave('bookings', fn ($query) => $query->occupying($start, $end)->whereKeyNot($exceptBooking ?? 0));
    }

    private function assertFree(Booking $booking): void
    {
        $overlapping = Booking::occupying($booking->start_date, $booking->end_date)->whereKeyNot($booking->id ?? 0);
        $errors = [];

        if ($other = (clone $overlapping)->firstWhere('vehicle_id', $booking->vehicle_id)) {
            $errors['vehicle_id'] = "This vehicle is already booked {$this->period($other)}.";
        } elseif ($other = Maintenance::occupying($booking->start_date, $booking->end_date)->firstWhere('vehicle_id', $booking->vehicle_id)) {
            $errors['vehicle_id'] = "This vehicle is in maintenance from {$other->start_date->format('Y-m-d')} to {$other->end_date->format('Y-m-d')}.";
        }
        if ($booking->driver_id && $other = (clone $overlapping)->firstWhere('driver_id', $booking->driver_id)) {
            $errors['driver_id'] = "This driver is already booked {$this->period($other)}.";
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function period(Booking $booking): string
    {
        return "from {$booking->start_date->format('Y-m-d H:i')} to {$booking->end_date->format('Y-m-d H:i')}";
    }
}
