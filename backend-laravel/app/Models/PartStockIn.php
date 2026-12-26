<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'part_id',
    'price',
    'qty',
    'purchase_date',
])]
class PartStockIn extends Model
{
    /** @return BelongsTo<Part, $this> */
    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'purchase_date' => 'date:Y-m-d',
        ];
    }
}
