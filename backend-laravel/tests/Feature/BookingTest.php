<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\MaintenanceStatus;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Maintenance;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

/** The factory booking and maintenance run from 10 to 12 January 2027, the booking from 09:00 to 18:00. */
class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    private function input(array $overrides = []): array
    {
        return $overrides + [
            'customer_id' => Customer::factory()->create()->id,
            'vehicle_id' => $overrides['vehicle_id'] ?? Vehicle::factory()->create()->id,
            'driver_id' => null, 'type' => 'round', 'start_location' => 'Dhaka', 'end_location' => 'Sylhet',
            'start_date' => '2027-01-11T10:00', 'end_date' => '2027-01-11T20:00',
            'approx_km' => 240, 'amount' => '12000.50', 'status' => 'yet to start',
        ];
    }

    public function test_bookings_can_be_managed(): void
    {
        $input = $this->input();
        $driver = Driver::factory()->create();

        $id = $this->postJson('/api/bookings', $input)->assertCreated()->assertJson(['data' => $input + ['driver_name' => null]])->json('data.id');
        $this->putJson("/api/bookings/$id", ['driver_id' => $driver->id, 'status' => 'on going'] + $input)
            ->assertOk()->assertJsonPath('data.driver_name', $driver->user->name)->assertJsonPath('data.status', 'on going');
        $this->getJson("/api/bookings/$id")->assertJsonPath('data.start_date', '2027-01-11T10:00');
        $this->deleteJson("/api/bookings/$id")->assertNoContent();
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_bad_input_is_rejected(): void
    {
        $this->postJson('/api/bookings')->assertJsonValidationErrors(array_diff(array_keys($this->input()), ['driver_id']));
        $this->postJson('/api/bookings', $this->input([
            'customer_id' => 999, 'vehicle_id' => 999, 'driver_id' => 999, 'type' => 'x', 'end_date' => '2027-01-11T10:00',
            'approx_km' => '45km', 'amount' => -1, 'status' => 'x',
        ]))->assertJsonValidationErrors(['customer_id', 'vehicle_id', 'driver_id', 'type', 'end_date', 'approx_km', 'amount', 'status']);
    }

    #[TestWith(['2027-01-09T09:00', '2027-01-10T09:01'])]
    #[TestWith(['2027-01-12T17:59', '2027-01-13T09:00'])]
    #[TestWith(['2027-01-11T10:00', '2027-01-11T11:00'])]
    #[TestWith(['2027-01-01T00:00', '2027-01-31T00:00'])]
    #[TestWith(['2027-01-10T09:00', '2027-01-12T18:00'])]
    public function test_busy_vehicle_and_driver_are_refused(string $start, string $end): void
    {
        $driver = Driver::factory()->create();
        $booking = Booking::factory()->for($driver)->create();
        $time = ['start_date' => $start, 'end_date' => $end];

        $this->postJson('/api/bookings', $this->input($time + ['vehicle_id' => $booking->vehicle_id]))
            ->assertJsonValidationErrors(['vehicle_id' => 'already booked from 2027-01-10 09:00 to 2027-01-12 18:00'])->assertJsonMissingValidationErrors('driver_id');
        $this->postJson('/api/bookings', $this->input($time + ['driver_id' => $driver->id]))
            ->assertJsonValidationErrors(['driver_id' => 'already booked'])->assertJsonMissingValidationErrors('vehicle_id');
        $this->assertDatabaseCount('bookings', 1);
    }

    #[TestWith(['2027-01-09T09:00', '2027-01-10T09:00'])]
    #[TestWith(['2027-01-12T18:00', '2027-01-13T09:00'])]
    public function test_bookings_may_follow_each_other_directly(string $start, string $end): void
    {
        $driver = Driver::factory()->create();
        $booking = Booking::factory()->for($driver)->create();

        $this->postJson('/api/bookings', $this->input(['vehicle_id' => $booking->vehicle_id, 'driver_id' => $driver->id, 'start_date' => $start, 'end_date' => $end]))
            ->assertCreated();
    }

    public function test_bookings_without_a_driver_do_not_block_each_other(): void
    {
        Booking::factory()->create();

        $this->postJson('/api/bookings', $this->input())->assertCreated();
    }

    public function test_cancelled_booking_blocks_nothing_until_it_is_revived(): void
    {
        $cancelled = Booking::factory()->create(['status' => BookingStatus::Cancelled]);
        $time = ['vehicle_id' => $cancelled->vehicle_id];

        $this->postJson('/api/bookings', $this->input($time))->assertCreated();
        $this->postJson('/api/bookings', $this->input($time + ['status' => 'cancelled']))->assertCreated();

        $this->putJson("/api/bookings/{$cancelled->id}", $this->input($time))->assertJsonValidationErrors('vehicle_id');
        $this->assertSame(BookingStatus::Cancelled, $cancelled->fresh()->status);
    }

    public function test_booking_does_not_block_its_own_update_but_others_do(): void
    {
        $booking = Booking::factory()->create();
        $other = Booking::factory()->create();

        $this->putJson("/api/bookings/{$booking->id}", $this->input(['vehicle_id' => $booking->vehicle_id]))->assertOk();
        $this->putJson("/api/bookings/{$booking->id}", $this->input(['vehicle_id' => $other->vehicle_id]))->assertJsonValidationErrors('vehicle_id');
    }

    #[TestWith(['2027-01-12T23:00', '2027-01-13T09:00', MaintenanceStatus::Planned, false])]
    #[TestWith(['2027-01-09T09:00', '2027-01-10T08:00', MaintenanceStatus::Ongoing, false])]
    #[TestWith(['2027-01-13T00:00', '2027-01-13T09:00', MaintenanceStatus::Planned, true])]
    #[TestWith(['2027-01-09T09:00', '2027-01-09T23:59', MaintenanceStatus::Ongoing, true])]
    #[TestWith(['2027-01-11T09:00', '2027-01-11T10:00', MaintenanceStatus::Completed, true])]
    public function test_vehicle_in_maintenance_is_refused_on_those_days(string $start, string $end, MaintenanceStatus $status, bool $allowed): void
    {
        $maintenance = Maintenance::factory()->create(['status' => $status]);

        $response = $this->postJson('/api/bookings', $this->input(['vehicle_id' => $maintenance->vehicle_id, 'start_date' => $start, 'end_date' => $end]));

        $allowed ? $response->assertCreated() : $response->assertJsonValidationErrors(['vehicle_id' => 'in maintenance from 2027-01-10 to 2027-01-12']);
    }

    public function test_availability_agrees_with_the_booking_rules(): void
    {
        $driver = Driver::factory()->create();
        $booked = Booking::factory()->for($driver)->create();
        $serviced = Maintenance::factory()->create()->vehicle;
        $free = Vehicle::factory()->create();
        $freeDriver = Driver::factory()->create();
        $url = '/api/availability?start_date=2027-01-11T10:00&end_date=2027-01-11T12:00';

        $this->getJson($url)->assertExactJson(['data' => [
            'vehicles' => [['id' => $free->id, 'name' => $free->name]],
            'drivers' => [['id' => $freeDriver->id, 'name' => $freeDriver->user->name, 'status' => 'active']],
        ]]);

        $ids = $this->getJson("$url&booking_id={$booked->id}")->json('data');
        $this->assertEqualsCanonicalizing([$free->id, $booked->vehicle_id], array_column($ids['vehicles'], 'id'));
        $this->assertCount(2, $ids['drivers']);
        $this->assertNotContains($serviced->id, array_column($ids['vehicles'], 'id'));

        $this->getJson('/api/availability')->assertJsonValidationErrors(['start_date', 'end_date']);
    }

    public function test_list_is_newest_first_and_filtered(): void
    {
        $this->seed();

        $this->getJson('/api/bookings')->assertJsonPath('meta.total', 11)->assertJsonPath('data.0.id', 7);
        $this->getJson('/api/bookings?status=on going&driver_id=2')->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', 14);
        $this->getJson('/api/bookings?status=x')->assertJsonValidationErrors('status');
    }

    public function test_demo_bookings_obey_the_rules(): void
    {
        $this->seed();

        foreach (Booking::all() as $booking) {
            $data = collect($this->getJson("/api/bookings/{$booking->id}")->json('data'))->except(['id', 'customer_name', 'vehicle_name', 'driver_name'])->all();
            $this->putJson("/api/bookings/{$booking->id}", $data)->assertOk();
        }
    }
}
