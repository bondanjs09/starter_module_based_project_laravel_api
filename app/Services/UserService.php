<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function getAll()
    {
        return $this->userRepository->getAll();
    }

    public function create(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;

        return $this->userRepository->create($data);
    }

    public function getById(string $id)
    {
        return $this->userRepository->findById($id);
    }

    public function update(string $id, array $data)
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            return null;
        }

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userRepository->update($user, $data);
    }

    public function delete(string $id)
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            return false;
        }

        return $this->userRepository->delete($user);
    }
}
