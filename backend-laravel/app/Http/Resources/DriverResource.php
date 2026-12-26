<?php

namespace App\Http\Resources;

use App\Models\Driver;
use App\Services\RecordFiles;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Driver */
class DriverResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->user->name,
            'email' => $this->user->email,
            'phone' => $this->phone,
            'age' => $this->age,
            'license_no' => $this->license_no,
            'license_expire_date' => $this->license_expire_date?->format('Y-m-d'),
            'experience' => $this->experience,
            'joining_date' => $this->joining_date?->format('Y-m-d'),
            'reference' => $this->reference,
            'address' => $this->address,
            'status' => $this->status,
            'photo_url' => RecordFiles::url($this->photo),
            'documents_url' => RecordFiles::url($this->documents),
        ];
    }
}
