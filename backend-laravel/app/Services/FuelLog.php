<?php

namespace App\Services;

use App\Models\Fuel;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Keeps the odometer readings of a vehicle in the order of their dates. */
class FuelLog
{
    /**
     * @param  array<string, mixed>  $data  validated input
     *
     * @throws ValidationException when the reading does not fit between its neighbours
     */
    public function save(Fuel $fuel, array $data): void
    {
        DB::transaction(function () use ($fuel, $data) {
            // Locks before plain reads; PartStock::lock() explains why.
            Vehicle::whereKey($data['vehicle_id'])->lockForUpdate()->first();
            $fuel->lockAndFill($data);

            $this->assertInOrder($fuel);
            $fuel->save();
        });
    }

    private function assertInOrder(Fuel $fuel): void
    {
        // Entries of the same day have no time, so their order is unknown.
        $others = Fuel::where('vehicle_id', $fuel->vehicle_id)->whereKeyNot($fuel->id ?? 0);
        $before = (clone $others)->whereDate('fill_date', '<', $fuel->fill_date)->orderByDesc('odometer')->first();
        $after = (clone $others)->whereDate('fill_date', '>', $fuel->fill_date)->orderBy('odometer')->first();

        if ($before && (float) $fuel->odometer < (float) $before->odometer) {
            throw ValidationException::withMessages(['odometer' => "The odometer already read {$before->odometer} on {$before->fill_date->format('Y-m-d')}."]);
        }
        if ($after && (float) $fuel->odometer > (float) $after->odometer) {
            throw ValidationException::withMessages(['odometer' => "The odometer read only {$after->odometer} on {$after->fill_date->format('Y-m-d')}."]);
        }
    }
}
