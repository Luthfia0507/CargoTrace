<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom transport_mode sudah tersedia.
    }

    public function down(): void
    {
        // Tidak menghapus kolom yang sudah ada sebelumnya.
    }
};