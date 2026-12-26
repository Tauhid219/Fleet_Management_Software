<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Driver;
use App\Models\DriverPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use RuntimeException;
use Tests\TestCase;

class DriverTest extends TestCase
{
    use RefreshDatabase;

    private const INPUT = [
        'name' => 'Karim', 'email' => 'karim@example.com', 'phone' => '01700000000', 'age' => 35,
        'license_no' => 'DL1', 'license_expire_date' => '2030-01-31', 'experience' => '10 years',
        'joining_date' => '2024-02-01', 'reference' => 'Rahim', 'address' => 'Dhaka', 'status' => 'active',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_driver_is_created_with_an_account_and_files(): void
    {
        $this->post('/api/drivers', [...self::INPUT, 'photo' => UploadedFile::fake()->image('a.jpg'), 'documents' => UploadedFile::fake()->image('b.png')])
            ->assertCreated()->assertJson(['data' => self::INPUT]);

        $driver = Driver::sole();
        $this->assertSame(UserRole::Driver, $driver->user->role);
        Storage::assertExists([$driver->photo, $driver->documents]);
    }

    public function test_driver_list_is_sorted_and_tolerates_missing_details(): void
    {
        $this->seed();

        $response = $this->getJson('/api/drivers')->assertOk()->assertJsonCount(10, 'data')
            ->assertJsonPath('data.0.name', 'Ahmad')->assertJsonPath('data.1.name', 'Alamin')->assertJsonPath('data.1.phone', null);
        $this->assertStringNotContainsString('password', $response->content());
    }

    public function test_bad_input_is_rejected(): void
    {
        $other = Driver::factory()->create();

        $this->postJson('/api/drivers')->assertJsonValidationErrors(['name', 'email', 'phone', 'license_no', 'license_expire_date', 'status']);
        $this->postJson('/api/drivers', ['email' => $other->user->email, 'license_no' => $other->license_no, 'age' => 17, 'status' => 'x', 'joining_date' => '2102-06-01x'] + self::INPUT)
            ->assertJsonValidationErrors(['email', 'license_no', 'age', 'status', 'joining_date']);
        $this->assertDatabaseCount('drivers', 1);
    }

    public function test_update_changes_both_tables_and_keeps_files_that_are_not_replaced(): void
    {
        $id = $this->post('/api/drivers', [...self::INPUT, 'photo' => UploadedFile::fake()->image('a.jpg'), 'documents' => UploadedFile::fake()->image('b.png')])->json('data.id');
        $old = Driver::find($id);

        $this->putJson("/api/drivers/$id", ['name' => 'Karim Mia', 'phone' => '018'] + self::INPUT)
            ->assertOk()->assertJsonPath('data.name', 'Karim Mia')->assertJsonPath('data.phone', '018');
        $this->assertSame([$old->photo, $old->documents], [Driver::find($id)->photo, Driver::find($id)->documents]);

        $this->post("/api/drivers/$id", [...self::INPUT, '_method' => 'PUT', 'photo' => UploadedFile::fake()->image('c.jpg')])->assertOk();
        Storage::assertMissing($old->photo);
        Storage::assertExists([Driver::find($id)->photo, $old->documents]);
        $this->assertSame($old->user->password, User::find($old->user_id)->password);
    }

    public function test_failed_save_leaves_no_account_and_no_file(): void
    {
        Driver::saving(fn () => throw new RuntimeException('disk full'));

        $this->post('/api/drivers', [...self::INPUT, 'photo' => UploadedFile::fake()->image('a.jpg')])->assertServerError();

        $this->assertDatabaseMissing('users', ['email' => self::INPUT['email']]);
        $this->assertSame([], Storage::allFiles());
    }

    public function test_deleting_a_driver_deletes_the_account_and_files(): void
    {
        $id = $this->post('/api/drivers', [...self::INPUT, 'photo' => UploadedFile::fake()->image('a.jpg')])->json('data.id');

        $this->deleteJson("/api/drivers/$id")->assertNoContent();

        $this->assertDatabaseCount('drivers', 0);
        $this->assertDatabaseMissing('users', ['email' => self::INPUT['email']]);
        $this->assertSame([], Storage::allFiles());
    }

    public function test_driver_with_history_is_kept_completely(): void
    {
        $driver = DriverPayment::factory()->create()->driver;
        $path = UploadedFile::fake()->image('a.jpg')->store('drivers');
        $driver->update(['photo' => $path]);

        $this->deleteJson("/api/drivers/{$driver->id}")->assertConflict();

        $this->assertModelExists($driver);
        $this->assertModelExists($driver->user);
        Storage::assertExists($path);
    }
}
