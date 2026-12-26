<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IncomeExpenseRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'trans_date' => ['required', 'date_format:Y-m-d'],
            'amount' => ['required', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'type' => ['required', Rule::enum(TransactionType::class)],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
