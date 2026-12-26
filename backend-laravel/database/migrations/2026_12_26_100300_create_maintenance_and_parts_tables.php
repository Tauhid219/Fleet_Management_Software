<?php

use App\Enums\ActiveStatus;
use App\Enums\MaintenanceStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();
            $table->foreignId('vendor_id')->constrained()->restrictOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->text('details');
            $table->decimal('cost', 12, 2);
            $table->enum('status', MaintenanceStatus::cases());
            $table->timestamps();
        });

        Schema::create('parts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('details')->nullable();
            $table->enum('status', ActiveStatus::cases());
            $table->timestamps();
        });

        Schema::create('maintenance_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_id')->constrained()->cascadeOnDelete();
            $table->foreignId('part_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('qty');
            $table->date('used_on');
            $table->timestamps();
        });

        Schema::create('part_stock_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_id')->constrained()->restrictOnDelete();
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('qty');
            $table->date('purchase_date');
            $table->timestamps();
        });

        Schema::create('part_stock_outs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('qty');
            $table->date('out_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('part_stock_outs');
        Schema::dropIfExists('part_stock_ins');
        Schema::dropIfExists('maintenance_parts');
        Schema::dropIfExists('parts');
        Schema::dropIfExists('maintenances');
    }
};
