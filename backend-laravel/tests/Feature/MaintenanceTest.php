<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Maintenance;
use App\Models\Part;
use App\Models\PartStockIn;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class MaintenanceTest extends TestCase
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
            'vehicle_id' => $overrides['vehicle_id'] ?? Vehicle::factory()->create()->id,
            'vendor_id' => Vendor::factory()->create()->id,
            'start_date' => '2027-01-10', 'end_date' => '2027-01-12', 'details' => 'Brakes',
            'cost' => '4500.00', 'status' => 'planned', 'parts' => [],
        ];
    }

    private function stock(Part $part): int
    {
        return Part::find($part->id)->stock();
    }

    public function test_maintenance_takes_parts_from_the_stock_and_returns_them(): void
    {
        [$pads, $oil] = PartStockIn::factory(2)->create()->map->part;
        $input = $this->input(['parts' => [['part_id' => $pads->id, 'qty' => 4], ['part_id' => $oil->id, 'qty' => 10]]]);

        $id = $this->postJson('/api/maintenances', $input)->assertCreated()->assertJson(['data' => $input])
            ->assertJsonPath('data.parts.0.part_name', $pads->name)->json('data.id');
        $this->assertSame([6, 0], [$this->stock($pads), $this->stock($oil)]);
        $this->assertSame('2027-01-12', Maintenance::find($id)->parts[0]->used_on->format('Y-m-d'));

        $this->putJson("/api/maintenances/$id", ['parts' => [['part_id' => $pads->id, 'qty' => 10]]] + $input)->assertOk()->assertJsonCount(1, 'data.parts');
        $this->assertSame([0, 10], [$this->stock($pads), $this->stock($oil)]);

        $this->deleteJson("/api/maintenances/$id")->assertNoContent();
        $this->assertSame([10, 10], [$this->stock($pads), $this->stock($oil)]);
    }

    public function test_too_few_parts_undo_the_whole_save(): void
    {
        $part = PartStockIn::factory()->create()->part;
        $none = Part::factory()->create();

        $this->postJson('/api/maintenances', $this->input(['parts' => [['part_id' => $part->id, 'qty' => 1], ['part_id' => $none->id, 'qty' => 2]]]))
            ->assertJsonValidationErrors(['parts' => "Not enough {$none->name} in stock: 2 short."]);

        $this->assertDatabaseCount('maintenances', 0);
        $this->assertSame(10, $this->stock($part));

        $id = $this->postJson('/api/maintenances', $this->input(['parts' => [['part_id' => $part->id, 'qty' => 3]]]))->json('data.id');
        $this->putJson("/api/maintenances/$id", $this->input(['details' => 'Changed', 'parts' => [['part_id' => $part->id, 'qty' => 11]]]))->assertJsonValidationErrors('parts');
        $this->assertSame(7, $this->stock($part));
        $this->assertDatabaseHas('maintenances', ['id' => $id, 'details' => 'Brakes']);
    }

    public function test_bad_input_is_rejected(): void
    {
        $part = Part::factory()->create();

        $this->postJson('/api/maintenances')->assertJsonValidationErrors(array_keys($this->input()));
        $this->postJson('/api/maintenances', $this->input([
            'end_date' => '2027-01-09', 'status' => 'x', 'cost' => -1,
            'parts' => [['part_id' => $part->id, 'qty' => 0], ['part_id' => $part->id, 'qty' => 1], ['part_id' => 999, 'qty' => 1]],
        ]))->assertJsonValidationErrors(['end_date', 'status', 'cost', 'parts.0.qty', 'parts.1.part_id', 'parts.2.part_id']);
    }

    #[TestWith(['2027-01-12 23:00', '2027-01-14 09:00', 'planned', false])]
    #[TestWith(['2027-01-08 09:00', '2027-01-10 00:01', 'ongoing', false])]
    #[TestWith(['2027-01-13 00:00', '2027-01-14 09:00', 'planned', true])]
    #[TestWith(['2027-01-08 09:00', '2027-01-10 00:00', 'planned', true])]
    #[TestWith(['2027-01-11 09:00', '2027-01-11 12:00', 'completed', true])]
    public function test_booked_vehicle_is_refused_on_those_days(string $start, string $end, string $status, bool $allowed): void
    {
        $booking = Booking::factory()->create(['start_date' => $start, 'end_date' => $end]);
        $input = $this->input(['vehicle_id' => $booking->vehicle_id, 'status' => $status]);

        $response = $this->postJson('/api/maintenances', $input);
        $allowed ? $response->assertCreated() : $response->assertJsonValidationErrors(['vehicle_id' => 'This vehicle is booked from']);

        if (! $allowed) {
            $booking->update(['status' => BookingStatus::Cancelled]);
            $this->postJson('/api/maintenances', $input)->assertCreated();
        }
    }

    public function test_reopening_a_completed_maintenance_checks_the_bookings(): void
    {
        $booking = Booking::factory()->create();
        $input = $this->input(['vehicle_id' => $booking->vehicle_id, 'status' => 'completed']);
        $id = $this->postJson('/api/maintenances', $input)->assertCreated()->json('data.id');

        $this->putJson("/api/maintenances/$id", ['status' => 'ongoing'] + $input)->assertJsonValidationErrors('vehicle_id');
    }

    public function test_list_is_filtered(): void
    {
        $this->seed();

        $this->getJson('/api/maintenances')->assertJsonPath('data.*.id', [2, 3])->assertJsonPath('data.0.parts.0.part_name', 'Battery');
        $this->getJson('/api/maintenances?vehicle_id=2&status=completed')->assertJsonPath('data.*.id', [3]);
        $this->deleteJson('/api/vendors/1')->assertConflict();
    }
}
