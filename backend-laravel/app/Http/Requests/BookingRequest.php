<?php

namespace App\Http\Requests;

use App\Enums\BookingStatus;
use App\Enums\BookingType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            // May be assigned later.
            'driver_id' => ['nullable', 'integer', 'exists:drivers,id'],
            'type' => ['required', Rule::enum(BookingType::class)],
            'start_location' => ['required', 'string', 'max:255'],
            'end_location' => ['required', 'string', 'max:255'],
            // The format of <input type="datetime-local">, in local time.
            'start_date' => ['required', 'date_format:Y-m-d\TH:i'],
            'end_date' => ['required', 'date_format:Y-m-d\TH:i', 'after:start_date'],
            'approx_km' => ['required', 'integer', 'between:0,100000'],
            'amount' => ['required', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'status' => ['required', Rule::enum(BookingStatus::class)],
        ];
    }
}
