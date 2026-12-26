<?php

namespace App\Http\Resources;

use App\Models\PartStockIn;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PartStockIn */
class PartStockInResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'part_id' => $this->part_id,
            'part_name' => $this->part->name,
            'price' => $this->price,
            'qty' => $this->qty,
            'purchase_date' => $this->purchase_date->format('Y-m-d'),
        ];
    }
}
