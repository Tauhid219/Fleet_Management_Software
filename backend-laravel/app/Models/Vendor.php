<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'address',
    'phone',
    'email',
])]
class Vendor extends Model
{
    /** @return HasMany<Maintenance, $this> */
    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }

    /** @return HasMany<VendorPayment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(VendorPayment::class);
    }
}
