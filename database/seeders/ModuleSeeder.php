<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use Illuminate\Support\Str;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $name = 'User Management';
        $slug = Str::slug($name); // user-management

        // Cek apakah sudah ada (hindari duplicate)
        $exists = Module::withTrashed()
            ->where('slug', $slug)
            ->first();

        if ($exists) {

            // Jika ada tapi soft deleted → restore
            if ($exists->deleted_at !== null) {
                $exists->restore();
                $exists->update([
                    'is_active' => true,
                    'name' => $name
                ]);
            }

            return;
        }

        // Insert baru
        Module::create([
            'id' => (string) Str::uuid(),
            'name' => $name,
            'slug' => $slug,
            'is_active' => true,
        ]);
    }
}
