<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FuelRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],
            'fill_date' => ['required', 'date_format:Y-m-d'],
            'qty' => ['required', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
            'odometer' => ['required', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'amount' => ['required', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
