<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PartStockOutRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'part_id' => ['required', 'integer', 'exists:parts,id'],
            'qty' => ['required', 'integer', 'between:1,1000000'],
            'out_date' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
