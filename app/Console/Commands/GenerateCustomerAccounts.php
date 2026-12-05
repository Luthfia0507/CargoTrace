<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GenerateCustomerAccounts extends Command
{
    protected $signature = 'customers:generate-accounts';

    protected $description = 'Generate login accounts for customers without accounts';

    public function handle(): int
    {
        $role = Role::where('name', 'customer')->first();

        if (!$role) {
            $this->error('Role customer tidak ditemukan.');
            $this->line('Jalankan RoleSeeder terlebih dahulu.');

            return self::FAILURE;
        }

        $customers = Customer::whereNull('user_id')
            ->orderBy('id')
            ->get();

        if ($customers->isEmpty()) {
            $this->info('Semua Customer sudah memiliki akun login.');

            return self::SUCCESS;
        }

        $this->info('Pembuatan akun Customer dimulai.');
        $this->newLine();

        foreach ($customers as $customer) {
            $username = 'customer' . str_pad(
                (string) $customer->id,
                3,
                '0',
                STR_PAD_LEFT
            );

            $email = 'customer' . $customer->id . '@cargotrace.local';
            $password = Str::random(14);

            $credentials = DB::transaction(function () use (
                $customer,
                $role,
                $username,
                $email,
                $password
            ) {
                $user = User::create([
                    'name' => $customer->name,
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'role_id' => $role->id,
                ]);

                $customer->user()->associate($user);
                $customer->save();

                return true;
            });

            if ($credentials) {
                $this->line('Customer : ' . $customer->name);
                $this->line('Username : ' . $username);
                $this->line('Password : ' . $password);
                $this->line('-----------------------------------');
            }
        }

        $this->newLine();
        $this->info('Semua akun Customer berhasil dibuat.');
        $this->warn('Simpan username dan password tersebut dengan aman.');

        return self::SUCCESS;
    }
}