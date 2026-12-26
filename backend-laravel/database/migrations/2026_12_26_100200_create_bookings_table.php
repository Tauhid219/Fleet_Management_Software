<?php

use App\Enums\BookingStatus;
use App\Enums\BookingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained()->restrictOnDelete();
            $table->enum('type', BookingType::cases());
            $table->string('start_location');
            $table->string('end_location');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->unsignedInteger('approx_km');
            $table->decimal('amount', 12, 2);
            $table->enum('status', BookingStatus::cases());

            $table->index(['vehicle_id', 'start_date', 'end_date']);
            $table->index('start_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
