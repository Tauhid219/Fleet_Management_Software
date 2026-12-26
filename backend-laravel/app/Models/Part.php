<?php

namespace App\Models;

use App\Enums\ActiveStatus;
use Database\Factories\PartFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'details',
    'status',
])]
class Part extends Model
{
    /** @use HasFactory<PartFactory> */
    use HasFactory;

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

    /** Parts bought and not yet used. Load many parts with withStock() first. */
    public function stock(): int
    {
        if (! array_key_exists('stock_ins_sum_qty', $this->attributes)) {
            $this->loadSum('stockIns', 'qty')->loadSum('stockOuts', 'qty')->loadSum('maintenanceParts', 'qty');
        }

        return (int) $this->stock_ins_sum_qty - (int) $this->stock_outs_sum_qty - (int) $this->maintenance_parts_sum_qty;
    }

    /** @param  Builder<$this>  $query */
    #[Scope]
    protected function withStock(Builder $query): void
    {
        $query->withSum('stockIns', 'qty')->withSum('stockOuts', 'qty')->withSum('maintenanceParts', 'qty');
    }

    protected function casts(): array
    {
        return [
            'status' => ActiveStatus::class,
        ];
    }
}
