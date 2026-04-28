<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Repositories\Contracts\MappingRepositoryInterface;
use App\Models\User;

class MappingService
{
    public function __construct(
        protected MappingRepositoryInterface $mappingRepository
    ) {}

    public function assign(string $userId, string $moduleId)
    {
        return DB::transaction(function () use ($userId, $moduleId) {

            $existing = $this->mappingRepository->findMapping($userId, $moduleId);

            if ($existing) {

                if ($existing->deleted_at !== null) {
                    $this->mappingRepository->restore($existing->id);

                    return [
                        'status' => 200,
                        'message' => 'Mapping berhasil di-restore'
                    ];
                }

                return [
                    'status' => 409,
                    'message' => 'Mapping sudah ada'
                ];
            }

            $this->mappingRepository->insert([
                'id'         => (string) Str::uuid(),
                'user_id'    => $userId,
                'module_id'  => $moduleId,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'status' => 201,
                'message' => 'Module berhasil di-assign ke user'
            ];
        });
    }

    public function revoke(string $userId, string $moduleId)
    {
        $existing = $this->mappingRepository->findMapping($userId, $moduleId);

        if (!$existing || $existing->deleted_at !== null) {
            return [
                'status' => 404,
                'message' => 'Mapping tidak ditemukan'
            ];
        }

        $this->mappingRepository->softDelete($existing->id);

        return [
            'status' => 200,
            'message' => 'Module berhasil di-revoke dari user'
        ];
    }

    public function getUserModules(string $userId)
    {
        $user = User::where('id', $userId)->first();

        if (!$user) {
            return [
                'status' => 404,
                'message' => 'User tidak ditemukan',
                'data' => null
            ];
        }

        $modules = $this->mappingRepository->getUserModules($userId);

        return [
            'status' => 200,
            'message' => 'List module user',
            'data' => $modules
        ];
    }
}
