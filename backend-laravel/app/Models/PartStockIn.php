<?php

namespace App\Models;

use Database\Factories\PartStockInFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
    /** @use HasFactory<PartStockInFactory> */
    use HasFactory;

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
            'price' => 'decimal:2',
            'purchase_date' => 'date:Y-m-d',
        ];
    }
}
