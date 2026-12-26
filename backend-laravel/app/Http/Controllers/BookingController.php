<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Services\BookingSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    private const PER_PAGE = 50;

    public function __construct(private readonly BookingSchedule $schedule) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'customer_id' => ['nullable', 'integer'],
            'vehicle_id' => ['nullable', 'integer'],
            'driver_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::enum(BookingStatus::class)],
        ]);

        return BookingResource::collection(
            Booking::with(BookingResource::RELATIONS)
                ->where(array_filter($filters))
                ->latest('start_date')->latest('id')
                ->paginate(self::PER_PAGE)->withQueryString()
        );
    }

    public function store(BookingRequest $request): BookingResource
    {
        $booking = new Booking;
        $this->schedule->save($booking, $request->validated());

        return new BookingResource($booking);
    }

    public function show(Booking $booking): BookingResource
    {
        return new BookingResource($booking);
    }

    public function update(BookingRequest $request, Booking $booking): BookingResource
    {
        $this->schedule->save($booking, $request->validated());

        return new BookingResource($booking);
    }

    public function destroy(Booking $booking): Response
    {
        $booking->delete();

        return response()->noContent();
    }
}
