<?php

namespace App\Models;

use App\Models\Concerns\LocksForChange;
use Database\Factories\VendorPaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
    /** @use HasFactory<VendorPaymentFactory> */
    use HasFactory, LocksForChange;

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
            'maintenance_id' => 'integer',
            'vendor_id' => 'integer',
            'paid_amount' => 'decimal:2',
            'payment_date' => 'date:Y-m-d',
        ];
    }
}
