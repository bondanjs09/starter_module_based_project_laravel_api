<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Repositories\Contracts\MappingRepositoryInterface;

class MappingRepository implements MappingRepositoryInterface
{
    protected string $table = 'mba_trans_mapping_user_module_tbl';

    public function findMapping(string $userId, string $moduleId)
    {
        return DB::table($this->table)
            ->where('user_id', $userId)
            ->where('module_id', $moduleId)
            ->first();
    }

    public function insert(array $data): void
    {
        DB::table($this->table)->insert($data);
    }

    public function restore(string $id): void
    {
        DB::table($this->table)
            ->where('id', $id)
            ->update([
                'deleted_at' => null,
                'is_active'  => true,
                'updated_at' => now()
            ]);
    }

    public function softDelete(string $id): void
    {
        DB::table($this->table)
            ->where('id', $id)
            ->update([
                'deleted_at' => now(),
                'is_active'  => false,
                'updated_at' => now()
            ]);
    }

    public function getUserModules(string $userId)
    {
        return DB::table($this->table . ' as map')
            ->join('mba_masterdata_modules_tbl as m', 'm.id', '=', 'map.module_id')
            ->where('map.user_id', $userId)
            ->whereNull('map.deleted_at')
            ->where('map.is_active', true)
            ->select('m.id', 'm.name', 'm.slug')
            ->get();
    }
}
