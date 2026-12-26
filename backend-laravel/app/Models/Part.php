<?php

namespace App\Models;

use App\Enums\ActiveStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'details',
    'status',
])]
class Part extends Model
{
    /** @return HasMany<PartStockIn, $this> */
    public function stockIns(): HasMany
    {
        return $this->hasMany(PartStockIn::class);
    }

    /** @return HasMany<PartStockOut, $this> */
    public function stockOuts(): HasMany
    {
        return $this->hasMany(PartStockOut::class);
    }

    /** @return HasMany<MaintenancePart, $this> */
    public function maintenanceParts(): HasMany
    {
        return $this->hasMany(MaintenancePart::class);
    }

    protected function casts(): array
    {
        return [
            'status' => ActiveStatus::class,
        ];
    }
}
