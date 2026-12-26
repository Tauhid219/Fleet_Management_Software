<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PartStockInRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'part_id' => ['required', 'integer', 'exists:parts,id'],
            'qty' => ['required', 'integer', 'between:1,1000000'],
            'price' => ['required', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'purchase_date' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
