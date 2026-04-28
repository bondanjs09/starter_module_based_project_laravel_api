<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('SUPERADMIN_ACCOUNT_USERNAME');
        $password = env('SUPERADMIN_ACCOUNT_PASSWORD');

        if (!$username || !$password) {
            throw new \Exception('SUPERADMIN_ACCOUNT_USERNAME atau SUPERADMIN_ACCOUNT_PASSWORD belum diset di .env');
        }

        // Cek apakah user sudah ada
        $existingUser = User::where('username', $username)->first();

        if ($existingUser) {
            $this->command->info('Superadmin sudah ada, skip seeding.');
            return;
        }

        User::create([
            'username'   => $username,
            'password'   => Hash::make($password),
            'is_active'  => true,
        ]);

        $this->command->info('Superadmin berhasil dibuat.');
    }
}
