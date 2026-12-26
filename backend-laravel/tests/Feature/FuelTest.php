<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Fuel;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class FuelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_fuel_can_be_managed(): void
    {
        $vehicle = Vehicle::factory()->create();
        $driver = Driver::factory()->create();
        $input = ['vehicle_id' => $vehicle->id, 'driver_id' => $driver->id, 'fill_date' => '2026-12-05', 'qty' => '35.50', 'odometer' => '12000.00', 'amount' => '3905.00', 'remarks' => 'Full tank'];

        $id = $this->postJson('/api/fuels', $input)->assertCreated()
            ->assertJson(['data' => $input + ['vehicle_name' => $vehicle->name, 'driver_name' => $driver->user->name]])->json('data.id');
        $this->putJson("/api/fuels/$id", ['odometer' => 11000] + $input)->assertOk()->assertJsonPath('data.odometer', '11000.00');
        $this->getJson("/api/fuels/$id")->assertJsonPath('data.odometer', '11000.00');
        $this->deleteJson("/api/vehicles/{$vehicle->id}")->assertConflict();
        $this->deleteJson("/api/fuels/$id")->assertNoContent();
        $this->assertDatabaseCount('fuels', 0);
        $this->assertDatabaseCount('income_expenses', 0);
    }

    #[TestWith(['2026-12-15', 999.99, 'The odometer already read 1000.00 on 2026-12-10.'])]
    #[TestWith(['2026-12-15', 2000.01, 'The odometer read only 2000.00 on 2026-12-20.'])]
    #[TestWith(['2026-12-09', 1001, 'The odometer read only 1000.00 on 2026-12-10.'])]
    #[TestWith(['2026-12-21', 1999, 'The odometer already read 2000.00 on 2026-12-20.'])]
    #[TestWith(['2026-12-15', 1000, null])]
    #[TestWith(['2026-12-15', 2000, null])]
    #[TestWith(['2026-12-10', 900, null])]
    public function test_odometer_follows_the_dates(string $date, float $odometer, ?string $error): void
    {
        $vehicle = Vehicle::factory()->create();
        Fuel::factory()->for($vehicle)->create(['fill_date' => '2026-12-10', 'odometer' => 1000]);
        Fuel::factory()->for($vehicle)->create(['fill_date' => '2026-12-20', 'odometer' => 2000]);
        Fuel::factory()->create(['fill_date' => '2026-12-14', 'odometer' => 90000]);

        $response = $this->postJson('/api/fuels', ['vehicle_id' => $vehicle->id, 'driver_id' => Driver::factory()->create()->id, 'fill_date' => $date, 'qty' => 1, 'odometer' => $odometer, 'amount' => 1]);

        $error ? $response->assertJsonValidationErrors(['odometer' => $error]) : $response->assertCreated();
    }

    public function test_bad_input_is_rejected(): void
    {
        $fields = ['vehicle_id', 'driver_id', 'fill_date', 'qty', 'odometer', 'amount'];

        $this->postJson('/api/fuels')->assertJsonValidationErrors($fields);
        $this->postJson('/api/fuels', ['vehicle_id' => 999, 'driver_id' => 999, 'fill_date' => '05-12-2026', 'qty' => 0, 'odometer' => -1, 'amount' => 0])->assertJsonValidationErrors($fields);
    }

    public function test_list_is_newest_first_paged_and_filtered(): void
    {
        $vehicle = Vehicle::factory()->create();
        Fuel::factory(51)->for($vehicle)->for(Driver::factory())->create();
        $newest = Fuel::factory()->create(['fill_date' => '2026-12-20']);

        $this->getJson('/api/fuels')->assertJsonCount(50, 'data')->assertJsonPath('data.0.id', $newest->id)->assertJsonPath('meta.total', 52);
        $this->getJson("/api/fuels?vehicle_id={$vehicle->id}&page=2")->assertJsonCount(1, 'data');
        $this->getJson("/api/fuels?driver_id={$newest->driver_id}")->assertJsonPath('data.*.id', [$newest->id]);
    }
}
