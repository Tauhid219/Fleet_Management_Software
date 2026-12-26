<?php

namespace Database\Factories;

use App\Models\Part;
use App\Models\PartStockIn;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PartStockIn> */
class PartStockInFactory extends Factory
{
    public function definition(): array
    {
        return [
            'part_id' => Part::factory(),
            'price' => 100,
            'qty' => 10,
            'purchase_date' => '2026-12-01',
        ];
    }
}
