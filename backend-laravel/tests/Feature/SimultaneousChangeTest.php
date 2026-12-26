<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Fuel;
use App\Models\Maintenance;
use App\Models\Vehicle;
use App\Models\VendorPayment;
use App\Services\BookingSchedule;
use App\Services\FuelLog;
use App\Services\MaintenanceSchedule;
use App\Services\VendorAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Two requests read the same record, then both save it. The last one has to win completely. */
class SimultaneousChangeTest extends TestCase
{
    use RefreshDatabase;

    public static function records(): array
    {
        return [
            'booking' => [Booking::class, BookingSchedule::class, 'vehicle_id', Vehicle::class],
            'fuel' => [Fuel::class, FuelLog::class, 'vehicle_id', Vehicle::class],
            'maintenance' => [Maintenance::class, MaintenanceSchedule::class, 'vehicle_id', Vehicle::class],
            'vendor payment' => [VendorPayment::class, VendorAccount::class, 'maintenance_id', Maintenance::class],
        ];
    }

    /**
     * @param  class-string<Model>  $model
     * @param  class-string<Model>  $related
     */
    #[DataProvider('records')]
    public function test_the_last_change_is_saved_as_a_whole(string $model, string $service, string $field, string $related): void
    {
        $record = $model::factory()->create();
        $input = $record->only($record->getFillable()) + ['parts' => []];
        [$first, $second] = [$model::find($record->id), $model::find($record->id)];

        app($service)->save($first, [$field => $related::factory()->create()->id] + $input);
        app($service)->save($second, $input);

        $this->assertSame($input[$field], $record->fresh()->$field);
    }

    public function test_a_record_deleted_in_the_meantime_is_not_found(): void
    {
        $fuel = Fuel::factory()->create();
        Fuel::query()->delete();

        $this->expectException(ModelNotFoundException::class);
        app(FuelLog::class)->save($fuel, $fuel->only($fuel->getFillable()));
    }
}
