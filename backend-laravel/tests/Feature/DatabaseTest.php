<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Maintenance;
use App\Models\MaintenancePart;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Database\Seeders\DemoSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_is_complete(): void
    {
        $this->seed();

        foreach (['users' => 16, 'vehicle_types' => 8, 'vehicles' => 8, 'drivers' => 10, 'customers' => 7, 'bookings' => 11, 'vendors' => 2,
            'maintenances' => 2, 'parts' => 2, 'maintenance_parts' => 2, 'part_stock_ins' => 2, 'part_stock_outs' => 5] as $table => $count) {
            $this->assertDatabaseCount($table, $count);
        }
        $this->postJson('/api/login', ['email' => 'nasim@email.com', 'password' => '12345'])->assertOk();
    }

    public function test_demo_people_are_linked_to_the_right_accounts(): void
    {
        $this->seed();

        $this->assertSame(0, Customer::whereRelation('user', 'role', '!=', UserRole::Customer)->count());
        $this->assertSame(0, Driver::whereRelation('user', 'role', '!=', UserRole::Driver)->count());
        $this->assertSame('Alamin', Booking::find(5)->driver->user->name);
    }

    public function test_demo_data_is_refused_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->expectException(RuntimeException::class);
        (new DemoSeeder)->run();
    }

    public function test_records_with_history_cannot_be_deleted(): void
    {
        $this->seed();

        $records = [VehicleType::find(1), Vehicle::find(1), Customer::find(1), Driver::find(1), User::find(17)];
        foreach ($records as $record) {
            try {
                $record->delete();
                $this->fail($record::class.' was deleted.');
            } catch (QueryException) {
                $this->assertModelExists($record);
            }
        }
        $this->assertDatabaseCount('bookings', 11);
    }

    public function test_deleting_a_maintenance_deletes_its_part_lines(): void
    {
        $this->seed();

        Maintenance::find(2)->delete();

        $this->assertSame(0, MaintenancePart::where('maintenance_id', 2)->count());
    }
}
