<?php

namespace App\Models;

use App\Models\Concerns\LocksForChange;
use Database\Factories\FuelFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
    /** @use HasFactory<FuelFactory> */
    use HasFactory, LocksForChange;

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
            'vehicle_id' => 'integer',
            'driver_id' => 'integer',
            'fill_date' => 'date:Y-m-d',
            'qty' => 'decimal:2',
            'odometer' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }
}
