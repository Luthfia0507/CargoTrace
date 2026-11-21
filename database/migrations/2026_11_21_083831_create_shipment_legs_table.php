<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_legs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('shipment_id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            $table->foreignId('carrier_id')
                ->nullable()
                ->constrained('carriers')
                ->nullOnDelete();

            $table->foreignId('origin_location_id')
                ->constrained('locations');

            $table->foreignId('destination_location_id')
                ->constrained('locations');

            $table->unsignedInteger('sequence');
            $table->string('status')->default('pending');

            $table->dateTime('scheduled_departure_at')->nullable();
            $table->dateTime('actual_departure_at')->nullable();
            $table->dateTime('scheduled_arrival_at')->nullable();
            $table->dateTime('actual_arrival_at')->nullable();

            $table->timestamps();

            $table->unique(['shipment_id', 'sequence']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_legs');
    }
};