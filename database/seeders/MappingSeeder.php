<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Module;
use App\Models\Mapping;

class MappingSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('SUPERADMIN_ACCOUNT_USERNAME', 'superadmin');
        $moduleSlug = 'user-management';

        // Ambil user
        $user = User::where('username', $username)->first();

        if (!$user) {
            $this->command->warn("User {$username} tidak ditemukan, skip mapping.");
            return;
        }

        // Ambil module
        $module = Module::where('slug', $moduleSlug)->first();

        if (!$module) {
            $this->command->warn("Module {$moduleSlug} tidak ditemukan, skip mapping.");
            return;
        }

        // Cek existing mapping (termasuk yang soft deleted)
        $mapping = Mapping::withTrashed()
            ->where('user_id', $user->id)
            ->where('module_id', $module->id)
            ->first();

        if ($mapping) {

            // Jika soft deleted → restore
            if ($mapping->deleted_at !== null) {
                $mapping->restore();
                $mapping->update([
                    'is_active' => true,
                ]);
            }

            return;
        }

        // Insert baru
        Mapping::create([
            'id' => (string) Str::uuid(),
            'user_id' => $user->id,
            'module_id' => $module->id,
            'is_active' => true,
        ]);
    }
}
