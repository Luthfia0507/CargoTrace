<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            $table->string('tracking_number')->unique();

            $table->foreignId('sender_id')
                ->constrained('customers');

            $table->foreignId('recipient_id')
                ->constrained('customers');

            $table->foreignId('carrier_id')
                ->nullable()
                ->constrained('carriers')
                ->nullOnDelete();

            $table->foreignId('origin_location_id')
                ->constrained('locations');

            $table->foreignId('destination_location_id')
                ->constrained('locations');

            $table->string('transport_mode');
            $table->string('status')->default('pending');

            $table->text('package_description')->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            $table->decimal('declared_value', 15, 2)->nullable();
            $table->char('currency', 3)->default('USD');

            $table->dateTime('shipped_at')->nullable();
            $table->dateTime('estimated_delivery_at')->nullable();
            $table->dateTime('delivered_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};