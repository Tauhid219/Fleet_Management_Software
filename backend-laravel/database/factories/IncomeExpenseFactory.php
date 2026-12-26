<?php

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\IncomeExpense;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<IncomeExpense> */
class IncomeExpenseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vehicle_id' => Vehicle::factory(),
            'trans_date' => '2026-12-01',
            'amount' => 1500,
            'type' => TransactionType::Expense,
        ];
    }
}
