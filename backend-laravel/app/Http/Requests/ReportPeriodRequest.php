<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

/** First and last day of a report; by default the current month until today. */
class ReportPeriodRequest extends FormRequest
{
    private const MAX_DAYS = 366;

    public function rules(): array
    {
        return [
            'from' => ['nullable', 'required_with:to', 'date_format:Y-m-d'],
            'to' => ['nullable', 'required_with:from', 'date_format:Y-m-d', 'after_or_equal:from'],
        ];
    }

    /** @return list<callable> */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isEmpty() && $this->from()->diffInDays($this->to()) >= self::MAX_DAYS) {
                $validator->errors()->add('to', 'A report may cover at most '.self::MAX_DAYS.' days.');
            }
        }];
    }

    public function from(): Carbon
    {
        return $this->filled('from') ? Carbon::parse($this->input('from')) : today()->startOfMonth();
    }

    public function to(): Carbon
    {
        return $this->filled('to') ? Carbon::parse($this->input('to')) : today();
    }
}
