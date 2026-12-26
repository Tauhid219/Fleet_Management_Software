<?php

namespace Tests\Feature;

use App\Models\IncomeExpense;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IncomeExpenseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_income_and_expense_can_be_managed(): void
    {
        $vehicle = Vehicle::factory()->create();
        $input = ['vehicle_id' => $vehicle->id, 'trans_date' => '2026-12-05', 'amount' => '750.00', 'type' => 'expense', 'remarks' => 'Toll'];

        $id = $this->postJson('/api/income-expenses', $input)->assertCreated()
            ->assertJson(['data' => $input + ['vehicle_name' => $vehicle->name]])->json('data.id');
        $this->putJson("/api/income-expenses/$id", ['type' => 'income'] + $input)->assertOk()->assertJsonPath('data.type', 'income');
        $this->getJson("/api/income-expenses/$id")->assertJsonPath('data.type', 'income');
        $this->deleteJson("/api/income-expenses/$id")->assertNoContent();
        $this->assertDatabaseCount('income_expenses', 0);
    }

    public function test_bad_input_is_rejected(): void
    {
        $fields = ['vehicle_id', 'trans_date', 'amount', 'type'];

        $this->postJson('/api/income-expenses')->assertJsonValidationErrors($fields);
        $this->postJson('/api/income-expenses', ['vehicle_id' => 999, 'trans_date' => 'x', 'amount' => -5, 'type' => 'loan'])->assertJsonValidationErrors($fields);
    }

    public function test_list_is_newest_first_and_filtered(): void
    {
        $old = IncomeExpense::factory()->create();
        $new = IncomeExpense::factory()->create(['trans_date' => '2026-12-20', 'type' => 'income']);

        $this->getJson('/api/income-expenses')->assertJsonPath('data.*.id', [$new->id, $old->id]);
        $this->getJson('/api/income-expenses?type=expense')->assertJsonPath('data.*.id', [$old->id]);
        $this->getJson("/api/income-expenses?vehicle_id={$new->vehicle_id}")->assertJsonPath('data.*.id', [$new->id]);
        $this->getJson('/api/income-expenses?type=loan')->assertJsonValidationErrors('type');
    }
}
