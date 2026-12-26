<?php

use App\Enums\TransactionType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->foreignId('driver_id')->constrained()->restrictOnDelete();
            $table->date('fill_date');
            $table->decimal('qty', 10, 2);
            $table->decimal('odometer', 10, 2);
            $table->decimal('amount', 12, 2);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('driver_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained()->restrictOnDelete();
            $table->date('trans_date');
            $table->decimal('amount', 12, 2);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('income_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->date('trans_date');
            $table->decimal('amount', 12, 2);
            $table->enum('type', TransactionType::cases());
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_id')->constrained()->restrictOnDelete();
            $table->foreignId('vendor_id')->constrained()->restrictOnDelete();
            $table->decimal('paid_amount', 12, 2);
            $table->date('payment_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_payments');
        Schema::dropIfExists('income_expenses');
        Schema::dropIfExists('driver_payments');
        Schema::dropIfExists('fuels');
    }
};
