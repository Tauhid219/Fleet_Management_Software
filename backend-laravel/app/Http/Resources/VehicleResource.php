<?php

namespace App\Http\Resources;

use App\Models\Vehicle;
use App\Services\RecordFiles;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Vehicle */
class VehicleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'vehicle_type_id' => $this->vehicle_type_id,
            'vehicle_type' => new VehicleTypeResource($this->whenLoaded('vehicleType')),
            'name' => $this->name,
            'registration_no' => $this->registration_no,
            'model' => $this->model,
            'chassis_no' => $this->chassis_no,
            'manufacturer' => $this->manufacturer,
            'color' => $this->color,
            'expire_date' => $this->expire_date->format('Y-m-d'),
            'photo_url' => RecordFiles::url($this->photo),
            'documents_url' => RecordFiles::url($this->documents),
        ];
    }
}
