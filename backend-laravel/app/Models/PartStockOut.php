<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'part_id',
    'qty',
    'out_date',
])]
class PartStockOut extends Model
{
    /** @return BelongsTo<Part, $this> */
    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }

    protected function casts(): array
    {
        return [
            'part_id' => 'integer',
            'qty' => 'integer',
            'out_date' => 'date:Y-m-d',
        ];
    }
}
