<?php

namespace App\Services;

use App\Enums\MaintenanceStatus;
use App\Models\Booking;
use App\Models\Maintenance;
use App\Models\Vehicle;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Saves a maintenance together with the parts it uses. See also BookingSchedule. */
class MaintenanceSchedule
{
    public function __construct(private readonly PartStock $stock) {}

    /**
     * @param  array<string, mixed>  $data  validated input
     *
     * @throws ValidationException when the vehicle is booked, a part is out of stock or a payment does not fit
     */
    public function save(Maintenance $maintenance, array $data): void
    {
        $partIds = array_map(intval(...), array_column($data['parts'], 'part_id'));

        DB::transaction(function () use ($maintenance, $data, $partIds) {
            // All locks first; PartStock::lock() explains why. BookingSchedule locks the
            // same vehicle, so a booking and a maintenance cannot slip past each other.
            Vehicle::whereKey($data['vehicle_id'])->lockForUpdate()->first();
            $this->stock->lock($partIds);
            $maintenance->lockAndFill(Arr::except($data, 'parts'));

            if ($maintenance->status !== MaintenanceStatus::Completed) {
                $this->assertNotBooked($maintenance);
            }
            $this->assertMatchesPayments($maintenance);

            $maintenance->save();
            if (! $maintenance->wasRecentlyCreated) {
                // Deleting where nothing exists would lock a gap in the index and make
                // maintenances that are created at the same moment deadlock.
                $maintenance->parts()->delete();
            }
            $maintenance->parts()->createMany(array_map(
                fn (array $line) => Arr::only($line, ['part_id', 'qty']) + ['used_on' => $maintenance->end_date],
                $data['parts'],
            ));
            $this->stock->assertNotNegative($partIds, 'parts');
        });
    }

    private function assertMatchesPayments(Maintenance $maintenance): void
    {
        if (! $maintenance->exists || $maintenance->paid() == 0) {
            return;
        }
        if ($maintenance->isDirty('vendor_id')) {
            throw ValidationException::withMessages(['vendor_id' => 'This vendor has already been paid for this maintenance. Delete the payments first.']);
        }
        if ($maintenance->due() < 0) {
            $paid = number_format($maintenance->paid(), 2, '.', '');

            throw ValidationException::withMessages(['cost' => "$paid has already been paid, so the cost cannot be lower."]);
        }
    }

    private function assertNotBooked(Maintenance $maintenance): void
    {
        $booking = Booking::occupying($maintenance->start_date, $maintenance->end_date->copy()->addDay())
            ->oldest('start_date')
            ->firstWhere('vehicle_id', $maintenance->vehicle_id);

        if ($booking) {
            throw ValidationException::withMessages(['vehicle_id' => "This vehicle is booked from {$booking->start_date->format('Y-m-d H:i')} to {$booking->end_date->format('Y-m-d H:i')}. Move or cancel that booking first."]);
        }
    }
}
