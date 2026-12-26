<?php

namespace App\Models;

use App\Enums\ActiveStatus;
use Database\Factories\DriverFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'phone',
    'age',
    'license_no',
    'license_expire_date',
    'experience',
    'joining_date',
    'reference',
    'address',
    'status',
    'photo',
    'documents',
])]
class Driver extends Model
{
    /** @use HasFactory<DriverFactory> */
    use HasFactory;

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** @return HasMany<Fuel, $this> */
    public function fuels(): HasMany
    {
        return $this->hasMany(Fuel::class);
    }

    /** @return HasMany<DriverPayment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(DriverPayment::class);
    }

    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'license_expire_date' => 'date:Y-m-d',
            'joining_date' => 'date:Y-m-d',
            'status' => ActiveStatus::class,
        ];
    }
}
