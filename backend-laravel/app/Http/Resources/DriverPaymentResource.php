<?php

namespace App\Http\Resources;

use App\Models\DriverPayment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin DriverPayment */
class DriverPaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'driver_id' => $this->driver_id,
            'driver_name' => $this->driver->user->name,
            'trans_date' => $this->trans_date->format('Y-m-d'),
            'amount' => $this->amount,
            'remarks' => $this->remarks,
        ];
    }
}
