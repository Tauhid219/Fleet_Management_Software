<?php

namespace App\Http\Resources;

use App\Models\IncomeExpense;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin IncomeExpense */
class IncomeExpenseResource extends JsonResource
{
    /** Relations to load before a list is converted. */
    public const RELATIONS = ['vehicle'];

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'vehicle_id' => $this->vehicle_id,
            'vehicle_name' => $this->vehicle->name,
            'trans_date' => $this->trans_date->format('Y-m-d'),
            'amount' => $this->amount,
            'type' => $this->type,
            'remarks' => $this->remarks,
        ];
    }
}
