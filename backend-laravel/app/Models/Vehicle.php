<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'vehicle_type_id',
    'name',
    'registration_no',
    'model',
    'chassis_no',
    'manufacturer',
    'color',
    'expire_date',
    'photo',
    'documents',
])]
class Vehicle extends Model
{
    /** @return BelongsTo<VehicleType, $this> */
    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class);
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** @return HasMany<Maintenance, $this> */
    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }

    /** @return HasMany<Fuel, $this> */
    public function fuels(): HasMany
    {
        return $this->hasMany(Fuel::class);
    }

    /** @return HasMany<IncomeExpense, $this> */
    public function incomeExpenses(): HasMany
    {
        return $this->hasMany(IncomeExpense::class);
    }

    protected function casts(): array
    {
        return [
            'expire_date' => 'date:Y-m-d',
        ];
    }
}
