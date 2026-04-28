<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function getAll()
    {
        return User::query()
            ->latest()
            ->get();
    }

    public function findById(string $id): ?User
    {
        return User::with(['modules' => function ($q) {
            $q->select('mba_masterdata_modules_tbl.id', 'name', 'slug');
        }])->where('id', $id)->first();
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);
        return $user;
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }
}
