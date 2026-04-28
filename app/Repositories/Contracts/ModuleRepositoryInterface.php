<?php

namespace App\Repositories\Contracts;

use App\Models\Module;

interface ModuleRepositoryInterface
{
    public function getAll();
    public function findById(string $id): ?Module;
    public function findBySlug(string $slug): ?Module;
    public function create(array $data): Module;
    public function update(Module $module, array $data): Module;
    public function delete(Module $module): bool;
}
