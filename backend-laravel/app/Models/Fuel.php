<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'vehicle_id',
    'driver_id',
    'fill_date',
    'qty',
    'odometer',
    'amount',
    'remarks',
])]
class Fuel extends Model
{
    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return BelongsTo<Driver, $this> */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    protected function casts(): array
    {
        return [
            'fill_date' => 'date:Y-m-d',
            'qty' => 'decimal:2',
            'odometer' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }
}
