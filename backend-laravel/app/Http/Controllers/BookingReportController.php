<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Carbon;

/** Bookings that start in a period; by default the current month until today. */
class BookingReportController extends Controller
{
    private const MAX_DAYS = 366;

    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $input = $request->validate([
            'from' => ['nullable', 'required_with:to', 'date_format:Y-m-d'],
            'to' => ['nullable', 'required_with:from', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);
        $from = isset($input['from']) ? Carbon::parse($input['from']) : today()->startOfMonth();
        $to = isset($input['to']) ? Carbon::parse($input['to']) : today();
        abort_if($from->diffInDays($to) >= self::MAX_DAYS, 422, 'A report may cover at most '.self::MAX_DAYS.' days.');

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
