<?php

namespace App\Models;

use App\Enums\MaintenanceStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'vehicle_id',
    'vendor_id',
    'start_date',
    'end_date',
    'details',
    'cost',
    'status',
])]
class Maintenance extends Model
{
    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return BelongsTo<Vendor, $this> */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /** @return HasMany<MaintenancePart, $this> */
    public function parts(): HasMany
    {
        return $this->hasMany(MaintenancePart::class);
    }

    /** @return HasMany<VendorPayment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(VendorPayment::class);
    }

    protected function casts(): array
    {
        return [
            'start_date' => 'date:Y-m-d',
            'end_date' => 'date:Y-m-d',
            'cost' => 'decimal:2',
            'status' => MaintenanceStatus::class,
        ];
    }
}
