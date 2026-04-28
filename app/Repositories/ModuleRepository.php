<?php

namespace App\Repositories;

use App\Models\Module;
use App\Repositories\Contracts\ModuleRepositoryInterface;

class ModuleRepository implements ModuleRepositoryInterface
{
    public function getAll()
    {
        return Module::query()
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findById(string $id): ?Module
    {
        return Module::where('id', $id)
            ->whereNull('deleted_at')
            ->first();
    }

    public function findBySlug(string $slug): ?Module
    {
        return Module::where('slug', $slug)->first();
    }

    public function create(array $data): Module
    {
        return Module::create($data);
    }

    public function update(Module $module, array $data): Module
    {
        $module->update($data);
        return $module;
    }

    public function delete(Module $module): bool
    {
        return $module->delete();
    }
}
