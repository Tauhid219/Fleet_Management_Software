<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesRecordFiles;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
{
    use ValidatesRecordFiles;

    public function rules(): array
    {
        $vehicle = $this->route('vehicle');

        return [
            'vehicle_type_id' => ['required', 'integer', 'exists:vehicle_types,id'],
            'name' => ['required', 'string', 'max:255'],
            'registration_no' => ['required', 'string', 'max:255', Rule::unique('vehicles')->ignore($vehicle)],
            'model' => ['required', 'string', 'max:255'],
            'chassis_no' => ['required', 'string', 'max:255', Rule::unique('vehicles')->ignore($vehicle)],
            'manufacturer' => ['required', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:255'],
            'expire_date' => ['required', 'date_format:Y-m-d'],
            ...$this->fileRules(),
        ];
    }
}
