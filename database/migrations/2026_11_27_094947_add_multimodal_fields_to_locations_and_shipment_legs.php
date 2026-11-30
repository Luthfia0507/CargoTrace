<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan address hanya jika belum tersedia
        if (!Schema::hasColumn('locations', 'address')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->text('address')->nullable();
            });
        }

        // Tambahkan state hanya jika belum tersedia
        if (!Schema::hasColumn('locations', 'state')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->string('state')->nullable();
            });
        }

        // Tambahkan transport_mode hanya jika belum tersedia
        if (!Schema::hasColumn('shipment_legs', 'transport_mode')) {
            Schema::table('shipment_legs', function (Blueprint $table) {
                $table->string('transport_mode')->nullable();
            });
        }

        // Isi moda transportasi untuk tahapan lama yang masih kosong
        DB::table('shipment_legs')
            ->join(
                'shipments',
                'shipment_legs.shipment_id',
                '=',
                'shipments.id'
            )
            ->whereNull('shipment_legs.transport_mode')
            ->update([
                'shipment_legs.transport_mode' =>
                    DB::raw('shipments.transport_mode'),
            ]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('shipment_legs', 'transport_mode')) {
            Schema::table('shipment_legs', function (Blueprint $table) {
                $table->dropColumn('transport_mode');
            });
        }

        if (Schema::hasColumn('locations', 'state')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->dropColumn('state');
            });
        }

        if (Schema::hasColumn('locations', 'address')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->dropColumn('address');
            });
        }
    }
};
