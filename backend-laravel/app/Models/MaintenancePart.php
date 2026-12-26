<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'maintenance_id',
    'part_id',
    'qty',
    'used_on',
])]
class MaintenancePart extends Model
{
    /** @return BelongsTo<Maintenance, $this> */
    public function maintenance(): BelongsTo
    {
        return $this->belongsTo(Maintenance::class);
    }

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
            'used_on' => 'date:Y-m-d',
        ];
    }
}
