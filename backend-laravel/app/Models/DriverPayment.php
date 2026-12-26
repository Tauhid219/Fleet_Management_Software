<?php

namespace App\Models;

use Database\Factories\DriverPaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'driver_id',
    'trans_date',
    'amount',
    'remarks',
])]
class DriverPayment extends Model
{
    /** @use HasFactory<DriverPaymentFactory> */
    use HasFactory;

    /** @return BelongsTo<Driver, $this> */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    protected function casts(): array
    {
        return [
            'driver_id' => 'integer',
            'trans_date' => 'date:Y-m-d',
            'amount' => 'decimal:2',
        ];
    }
}
