<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    private function booking(string $start, array $attributes = []): Booking
    {
        return Booking::factory()->create(['start_date' => $start, 'end_date' => '2027-12-31 00:00'] + $attributes);
    }

    public function test_first_and_last_day_and_bookings_without_a_driver_are_included(): void
    {
        $this->booking('2027-01-09 23:59');
        $last = $this->booking('2027-01-12 23:59', ['amount' => '200.25']);
        $first = $this->booking('2027-01-10 00:00', ['amount' => '100.10']);
        $cancelled = $this->booking('2027-01-11 12:00', ['amount' => 999, 'status' => BookingStatus::Cancelled]);
        $this->booking('2027-01-13 00:00');

        $this->getJson('/api/reports/bookings?from=2027-01-10&to=2027-01-12')->assertOk()
            ->assertJsonPath('data.*.id', [$first->id, $cancelled->id, $last->id])
            ->assertJsonPath('data.0.driver_name', null)
            ->assertJsonPath('summary', ['from' => '2027-01-10', 'to' => '2027-01-12', 'bookings' => 3, 'cancelled' => 1, 'total_amount' => '300.35']);
    }

    public function test_default_period_is_this_month_until_today(): void
    {
        $this->travelTo('2027-03-15 10:00');
        $this->booking('2027-02-28 12:00');
        $today = $this->booking('2027-03-15 20:00');
        $this->booking('2027-03-16 08:00');

        $this->getJson('/api/reports/bookings')->assertJsonPath('data.*.id', [$today->id])
            ->assertJsonPath('summary.from', '2027-03-01')->assertJsonPath('summary.to', '2027-03-15');
    }

    public function test_bad_period_is_rejected(): void
    {
        $this->getJson('/api/reports/bookings?from=2027-01-10')->assertJsonValidationErrors('to');
        $this->getJson('/api/reports/bookings?from=2027-01-10&to=2027-01-09')->assertJsonValidationErrors('to');
        $this->getJson('/api/reports/bookings?from=2020-01-01&to=2027-01-01')->assertUnprocessable();
    }
}
