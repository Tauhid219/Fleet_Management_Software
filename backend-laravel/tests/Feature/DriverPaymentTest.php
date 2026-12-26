<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\DriverPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DriverPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_payments_can_be_managed(): void
    {
        $driver = Driver::factory()->create();
        $input = ['driver_id' => $driver->id, 'trans_date' => '2026-12-05', 'amount' => '1500.50', 'remarks' => 'Salary'];

        $id = $this->postJson('/api/driver-payments', $input)->assertCreated()
            ->assertJson(['data' => $input + ['driver_name' => $driver->user->name]])->json('data.id');
        $this->putJson("/api/driver-payments/$id", ['amount' => 2000, 'remarks' => null] + $input)
            ->assertOk()->assertJsonPath('data.amount', '2000.00')->assertJsonPath('data.remarks', null);
        $this->getJson("/api/driver-payments/$id")->assertJsonPath('data.amount', '2000.00');
        $this->deleteJson("/api/driver-payments/$id")->assertNoContent();
        $this->assertDatabaseCount('driver_payments', 0);
    }

    public function test_changing_the_driver_changes_the_name_in_the_answer(): void
    {
        $payment = DriverPayment::factory()->create();
        $other = Driver::factory()->create();

        $this->putJson("/api/driver-payments/{$payment->id}", ['driver_id' => $other->id, 'trans_date' => '2026-12-05', 'amount' => 1])
            ->assertJsonPath('data.driver_name', $other->user->name);
    }

    public function test_bad_input_is_rejected(): void
    {
        $this->postJson('/api/driver-payments')->assertJsonValidationErrors(['driver_id', 'trans_date', 'amount']);
        foreach ([0, -5, '1.234', 'abc', 10000000000] as $amount) {
            $this->postJson('/api/driver-payments', ['driver_id' => 999, 'trans_date' => '05-12-2026', 'amount' => $amount])
                ->assertJsonValidationErrors(['driver_id', 'trans_date', 'amount']);
        }
    }

    public function test_list_is_newest_first_paged_and_filtered(): void
    {
        $driver = Driver::factory()->create();
        DriverPayment::factory(51)->for($driver)->create();
        $newest = DriverPayment::factory()->create(['trans_date' => '2026-12-20']);

        $this->getJson('/api/driver-payments')->assertJsonCount(50, 'data')->assertJsonPath('data.0.id', $newest->id)->assertJsonPath('meta.total', 52);
        $this->getJson("/api/driver-payments?driver_id={$driver->id}&page=2")->assertJsonCount(1, 'data')->assertJsonPath('meta.total', 51);
    }
}
