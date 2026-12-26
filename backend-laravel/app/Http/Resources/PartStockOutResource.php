<?php

namespace App\Http\Resources;

use App\Models\PartStockOut;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PartStockOut */
class PartStockOutResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'part_id' => $this->part_id,
            'part_name' => $this->part->name,
            'qty' => $this->qty,
            'out_date' => $this->out_date->format('Y-m-d'),
        ];
    }
}
