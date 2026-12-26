<?php

namespace App\Models;

use App\Enums\TransactionType;
use Database\Factories\IncomeExpenseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'vehicle_id',
    'trans_date',
    'amount',
    'type',
    'remarks',
])]
class IncomeExpense extends Model
{
    /** @use HasFactory<IncomeExpenseFactory> */
    use HasFactory;

    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    protected function casts(): array
    {
        return [
            'vehicle_id' => 'integer',
            'trans_date' => 'date:Y-m-d',
            'amount' => 'decimal:2',
            'type' => TransactionType::class,
        ];
    }
}
