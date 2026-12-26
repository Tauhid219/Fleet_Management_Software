<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorPaymentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // The vendor is the one of the maintenance.
            'maintenance_id' => ['required', 'integer', 'exists:maintenances,id'],
            'paid_amount' => ['required', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'payment_date' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
