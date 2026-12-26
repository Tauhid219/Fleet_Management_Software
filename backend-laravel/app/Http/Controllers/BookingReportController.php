<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\ReportPeriodRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Bookings that start in the period. */
class BookingReportController extends Controller
{
    public function __invoke(ReportPeriodRequest $request): AnonymousResourceCollection
    {
        [$from, $to] = [$request->from(), $request->to()];

        $bookings = Booking::with(BookingResource::RELATIONS)
            ->where('start_date', '>=', $from)
            ->where('start_date', '<', $to->copy()->addDay())
            ->oldest('start_date')->oldest('id')
            ->get();
        $kept = $bookings->where('status', '!==', BookingStatus::Cancelled);

        return BookingResource::collection($bookings)->additional(['summary' => [
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'bookings' => $bookings->count(),
            'cancelled' => $bookings->count() - $kept->count(),
            // Cancelled bookings bring in no money.
            'total_amount' => number_format($kept->sum('amount'), 2, '.', ''),
        ]]);
    }
}
