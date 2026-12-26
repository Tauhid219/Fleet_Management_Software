<?php

namespace App\Http\Resources;

use App\Models\VendorPayment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin VendorPayment */
class VendorPaymentResource extends JsonResource
{
    /** Relations to load before a list is converted. */
    public const RELATIONS = ['maintenance.vehicle', 'vendor'];

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'maintenance_id' => $this->maintenance_id,
            'maintenance_details' => $this->maintenance->details,
            'vehicle_name' => $this->maintenance->vehicle->name,
            'vendor_id' => $this->vendor_id,
            'vendor_name' => $this->vendor->name,
            'paid_amount' => $this->paid_amount,
            'payment_date' => $this->payment_date->format('Y-m-d'),
        ];
    }
}
