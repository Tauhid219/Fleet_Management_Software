<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'maintenance_id',
    'vendor_id',
    'paid_amount',
    'payment_date',
])]
class VendorPayment extends Model
{
    /** @return BelongsTo<Maintenance, $this> */
    public function maintenance(): BelongsTo
    {
        return $this->belongsTo(Maintenance::class);
    }

    /** @return BelongsTo<Vendor, $this> */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    protected function casts(): array
    {
        return [
            'paid_amount' => 'decimal:2',
            'payment_date' => 'date:Y-m-d',
        ];
    }
}
