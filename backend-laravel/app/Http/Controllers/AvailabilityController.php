<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Services\BookingSchedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** Vehicles and drivers that a booking form can offer for the chosen time. */
class AvailabilityController extends Controller
{
    public function __invoke(Request $request, BookingSchedule $schedule): JsonResponse
    {
        $input = $request->validate([
            'start_date' => ['required', 'date_format:Y-m-d\TH:i'],
            'end_date' => ['required', 'date_format:Y-m-d\TH:i', 'after:start_date'],
            // The booking being edited does not block itself.
            'booking_id' => ['nullable', 'integer'],
        ]);
        $period = [Carbon::parse($input['start_date']), Carbon::parse($input['end_date']), $request->integer('booking_id')];

        return response()->json(['data' => [
            'vehicles' => $schedule->freeVehicles(...$period)->orderBy('name')->get(['id', 'name']),
            'drivers' => $schedule->freeDrivers(...$period)->with('user')->get()
                ->map(fn (Driver $driver) => ['id' => $driver->id, 'name' => $driver->user->name, 'status' => $driver->status])
                ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values(),
        ]]);
    }
}
