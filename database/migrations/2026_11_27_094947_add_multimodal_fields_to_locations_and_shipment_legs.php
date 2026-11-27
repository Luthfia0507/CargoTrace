
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan informasi alamat pada master Locations
        Schema::table('locations', function (Blueprint $table) {
            $table->text('address')->nullable();
            $table->string('state')->nullable();
        });

        // Menambahkan moda transportasi pada setiap tahapan perjalanan
        Schema::table('shipment_legs', function (Blueprint $table) {
            $table->string('transport_mode')->nullable();
        });

        // Mengisi moda transportasi tahapan lama
        // berdasarkan moda transportasi Shipment induknya.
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
        Schema::table('shipment_legs', function (Blueprint $table) {
            $table->dropColumn('transport_mode');
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn(['address', 'state']);
        });
    }
};
