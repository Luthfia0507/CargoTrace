<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipment_items', function (Blueprint $table) {
            $table->decimal('weight', 12, 4)->nullable()->change();
            $table->decimal('volume', 12, 6)->nullable()->change();
        });

        Schema::table('shipments', function (Blueprint $table) {
            $table->decimal('weight', 12, 4)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('shipment_items', function (Blueprint $table) {
            $table->decimal('weight', 10, 2)->nullable()->change();
            $table->decimal('volume', 10, 3)->nullable()->change();
        });

        Schema::table('shipments', function (Blueprint $table) {
            $table->decimal('weight', 10, 2)->nullable()->change();
        });
    }
};
