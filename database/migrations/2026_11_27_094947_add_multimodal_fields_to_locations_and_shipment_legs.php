
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan address jika belum tersedia
        if (!Schema::hasColumn('locations', 'address')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->text('address')->nullable();
            });
        }

        // Tambahkan state jika belum tersedia
        if (!Schema::hasColumn('locations', 'state')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->string('state')->nullable();
            });
        }

        // Tambahkan transport_mode jika belum tersedia
        if (!Schema::hasColumn('shipment_legs', 'transport_mode')) {
            Schema::table('shipment_legs', function (Blueprint $table) {
                $table->string('transport_mode')->nullable();
            });
        }

        // Salin data hanya jika kolom sumber tersedia
        if (
            Schema::hasColumn('shipments', 'transport_mode') &&
            Schema::hasColumn('shipment_legs', 'transport_mode')
        ) {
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
