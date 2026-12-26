<?php

namespace App\Models;

use App\Enums\MaintenanceStatus;
use App\Models\Concerns\LocksForChange;
use Carbon\CarbonInterface;
use Database\Factories\MaintenanceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
    /** @use HasFactory<MaintenanceFactory> */
    use HasFactory, LocksForChange;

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

    /** Total of the payments. Load many maintenances with withSum('payments', 'paid_amount') first. */
    public function paid(): float
    {
        if (! array_key_exists('payments_sum_paid_amount', $this->attributes)) {
            $this->loadSum('payments', 'paid_amount');
        }

        return round((float) $this->payments_sum_paid_amount, 2);
    }

    public function due(): float
    {
        return round((float) $this->cost - $this->paid(), 2);
    }

    /**
     * Unfinished maintenances on any day between the two times. The first and
     * last day count completely.
     *
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function occupying(Builder $query, CarbonInterface $start, CarbonInterface $end): void
    {
        $query->whereNot('status', MaintenanceStatus::Completed)
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start);
    }

    protected function casts(): array
    {
        return [
            'vehicle_id' => 'integer',
            'vendor_id' => 'integer',
            'start_date' => 'date:Y-m-d',
            'end_date' => 'date:Y-m-d',
            'cost' => 'decimal:2',
            'status' => MaintenanceStatus::class,
        ];
    }
}
