<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\BookingType;
use App\Models\Concerns\LocksForChange;
use Carbon\CarbonInterface;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'customer_id',
    'vehicle_id',
    'driver_id',
    'type',
    'start_location',
    'end_location',
    'start_date',
    'end_date',
    'approx_km',
    'amount',
    'status',
])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory, LocksForChange;

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return BelongsTo<Driver, $this> */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Bookings that keep their vehicle and driver busy at some moment between
     * the two times. One may start in the minute another ends.
     *
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function occupying(Builder $query, CarbonInterface $start, CarbonInterface $end): void
    {
        $query->whereNot('status', BookingStatus::Cancelled)
            ->where('start_date', '<', $end)
            ->where('end_date', '>', $start);
    }

    protected function casts(): array
    {
        return [
            'customer_id' => 'integer',
            'vehicle_id' => 'integer',
            'driver_id' => 'integer',
            'approx_km' => 'integer',
            'type' => BookingType::class,
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'amount' => 'decimal:2',
            'status' => BookingStatus::class,
        ];
    }
}
