<?php

namespace App\Http\Resources;

use App\Models\Fuel;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Fuel */
class FuelResource extends JsonResource
{
    /** Relations to load before a list is converted. */
    public const RELATIONS = ['vehicle', 'driver.user'];

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'vehicle_id' => $this->vehicle_id,
            'vehicle_name' => $this->vehicle->name,
            'driver_id' => $this->driver_id,
            'driver_name' => $this->driver->user->name,
            'fill_date' => $this->fill_date->format('Y-m-d'),
            'qty' => $this->qty,
            'odometer' => $this->odometer,
            'amount' => $this->amount,
            'remarks' => $this->remarks,
        ];
    }
}
