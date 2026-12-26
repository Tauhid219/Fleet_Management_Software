<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
{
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
            // 2 MB is also PHP's default upload_max_filesize.
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            'documents' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        // PHP itself drops a file above upload_max_filesize, before the max rule sees it.
        return ['uploaded' => 'The :attribute could not be uploaded. A file may be at most 2 MB.'];
    }
}
