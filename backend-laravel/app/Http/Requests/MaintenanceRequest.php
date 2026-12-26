<?php

namespace App\Http\Requests;

use App\Enums\MaintenanceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaintenanceRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'vendor_id' => ['required', 'integer', 'exists:vendors,id'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'details' => ['required', 'string', 'max:5000'],
            'cost' => ['required', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'status' => ['required', Rule::enum(MaintenanceStatus::class)],
            // The complete list of parts used. Send [] for none, so that they are never dropped by accident.
            'parts' => ['present', 'array', 'max:100'],
            'parts.*.part_id' => ['required', 'integer', 'distinct', 'exists:parts,id'],
            'parts.*.qty' => ['required', 'integer', 'between:1,1000000'],
        ];
    }
}
