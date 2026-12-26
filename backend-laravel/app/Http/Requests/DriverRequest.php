<?php

namespace App\Http\Requests;

use App\Enums\ActiveStatus;
use App\Http\Requests\Concerns\ValidatesRecordFiles;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DriverRequest extends FormRequest
{
    use ValidatesRecordFiles;

    public function rules(): array
    {
        $driver = $this->route('driver');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($driver?->user_id)],
            'phone' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'between:18,100'],
            'license_no' => ['required', 'string', 'max:255', Rule::unique('drivers')->ignore($driver)],
            'license_expire_date' => ['required', 'date_format:Y-m-d'],
            'experience' => ['nullable', 'string', 'max:255'],
            'joining_date' => ['nullable', 'date_format:Y-m-d'],
            'reference' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::enum(ActiveStatus::class)],
            ...$this->fileRules(),
        ];
    }
}
