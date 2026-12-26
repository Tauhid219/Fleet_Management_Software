<?php

namespace App\Http\Resources;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Booking */
class BookingResource extends JsonResource
{
    /** Relations to load before a list is converted. */
    public const RELATIONS = ['customer', 'vehicle', 'driver.user'];

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'customer_name' => $this->customer->name,
            'vehicle_id' => $this->vehicle_id,
            'vehicle_name' => $this->vehicle->name,
            'driver_id' => $this->driver_id,
            'driver_name' => $this->driver?->user->name,
            'type' => $this->type,
            'start_location' => $this->start_location,
            'end_location' => $this->end_location,
            'start_date' => $this->start_date->format('Y-m-d\TH:i'),
            'end_date' => $this->end_date->format('Y-m-d\TH:i'),
            'approx_km' => $this->approx_km,
            'amount' => $this->amount,
            'status' => $this->status,
        ];
    }
}
