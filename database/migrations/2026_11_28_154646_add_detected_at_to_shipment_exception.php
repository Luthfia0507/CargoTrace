<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipment_exceptions', function (Blueprint $table) {
            $table->dateTime('detected_at')
                ->nullable()
                ->after('description');
        });

        DB::table('shipment_exceptions')
            ->whereNull('detected_at')
            ->update([
                'detected_at' => DB::raw('created_at'),
            ]);
    }

    public function down(): void
    {
        Schema::table('shipment_exceptions', function (Blueprint $table) {
            $table->dropColumn('detected_at');
        });
    }
};
