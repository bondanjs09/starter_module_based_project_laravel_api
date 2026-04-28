<?php

namespace App\Repositories\Contracts;

interface MappingRepositoryInterface
{
    public function findMapping(string $userId, string $moduleId);
    public function insert(array $data): void;
    public function restore(string $id): void;
    public function softDelete(string $id): void;
    public function getUserModules(string $userId);
}
