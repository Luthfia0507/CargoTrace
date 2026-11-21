<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'description' => 'Administrator sistem',
            ],
            [
                'name' => 'operator',
                'description' => 'Petugas operasional pengiriman',
            ],
            [
                'name' => 'customer',
                'description' => 'Pelanggan pengguna layanan',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                ['description' => $role['description']]
            );
        }
    }
}