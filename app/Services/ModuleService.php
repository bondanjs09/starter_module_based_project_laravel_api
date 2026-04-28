<?php

namespace App\Services;

use App\Repositories\Contracts\ModuleRepositoryInterface;
use Illuminate\Support\Str;

class ModuleService
{
    public function __construct(
        protected ModuleRepositoryInterface $moduleRepository
    ) {}

    public function getAll()
    {
        return $this->moduleRepository->getAll();
    }

    public function create(array $data)
    {
        $slug = Str::slug($data['name']);

        if ($this->moduleRepository->findBySlug($slug)) {
            return [
                'status' => 422,
                'message' => 'Module dengan nama tersebut sudah ada'
            ];
        }

        $module = $this->moduleRepository->create([
            'name' => $data['name'],
            'slug' => $slug,
            'is_active' => true,
        ]);

        return [
            'status' => 201,
            'message' => 'Module berhasil dibuat',
            'data' => $module
        ];
    }

    public function getById(string $id)
    {
        $module = $this->moduleRepository->findById($id);

        if (!$module) {
            return [
                'status' => 404,
                'message' => 'Module tidak ditemukan'
            ];
        }

        return [
            'status' => 200,
            'message' => 'Detail module',
            'data' => $module
        ];
    }

    public function update(string $id, array $data)
    {
        $module = $this->moduleRepository->findById($id);

        if (!$module) {
            return [
                'status' => 404,
                'message' => 'Module tidak ditemukan'
            ];
        }

        $slug = Str::slug($data['name']);

        $existing = $this->moduleRepository->findBySlug($slug);

        if ($existing && $existing->id !== $module->id) {
            return [
                'status' => 422,
                'message' => 'Slug sudah digunakan'
            ];
        }

        $updated = $this->moduleRepository->update($module, [
            'name' => $data['name'],
            'slug' => $slug,
            'is_active' => $data['is_active'] ?? $module->is_active,
        ]);

        return [
            'status' => 200,
            'message' => 'Module berhasil diupdate',
            'data' => $updated
        ];
    }

    public function delete(string $id)
    {
        $module = $this->moduleRepository->findById($id);

        if (!$module) {
            return [
                'status' => 404,
                'message' => 'Module tidak ditemukan'
            ];
        }

        $this->moduleRepository->delete($module);

        return [
            'status' => 200,
            'message' => 'Module berhasil dihapus'
        ];
    }
}
