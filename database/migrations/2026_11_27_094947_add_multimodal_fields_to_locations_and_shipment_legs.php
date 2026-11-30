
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

        // Isi transport_mode dari tabel shipments
        // Menggunakan subquery agar kompatibel dengan SQLite dan MySQL
        if (
            Schema::hasColumn('shipments', 'transport_mode') &&
            Schema::hasColumn('shipment_legs', 'transport_mode')
        ) {
            DB::statement("
                UPDATE shipment_legs
                SET transport_mode = (
                    SELECT shipments.transport_mode
                    FROM shipments
                    WHERE shipments.id = shipment_legs.shipment_id
                )
                WHERE transport_mode IS NULL
                AND EXISTS (
                    SELECT 1
                    FROM shipments
                    WHERE shipments.id = shipment_legs.shipment_id
                )
            ");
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
