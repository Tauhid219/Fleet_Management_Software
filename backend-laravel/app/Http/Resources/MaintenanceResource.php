<?php

namespace App\Http\Resources;

use App\Models\Maintenance;
use App\Models\MaintenancePart;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Maintenance */
class MaintenanceResource extends JsonResource
{
    /** Relations to load before a list is converted. */
    public const RELATIONS = ['vehicle', 'vendor', 'parts.part'];

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'vehicle_id' => $this->vehicle_id,
            'vehicle_name' => $this->vehicle->name,
            'vendor_id' => $this->vendor_id,
            'vendor_name' => $this->vendor->name,
            'start_date' => $this->start_date->format('Y-m-d'),
            'end_date' => $this->end_date->format('Y-m-d'),
            'details' => $this->details,
            'cost' => $this->cost,
            'paid' => number_format($this->paid(), 2, '.', ''),
            'due' => number_format($this->due(), 2, '.', ''),
            'status' => $this->status,
            'parts' => $this->parts->map(fn (MaintenancePart $line) => [
                'part_id' => $line->part_id,
                'part_name' => $line->part->name,
                'qty' => $line->qty,
            ]),
        ];
    }
}
