<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\BookingType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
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

    protected function casts(): array
    {
        return [
            'type' => BookingType::class,
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'amount' => 'decimal:2',
            'status' => BookingStatus::class,
        ];
    }
}
