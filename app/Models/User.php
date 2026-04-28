<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Traits\HasUuid;

class User extends Authenticatable
{
    use HasApiTokens, HasUuid;

    protected $table = 'mba_masterdata_users_tbl';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'username',
        'password',
        'is_active'
    ];

    protected $hidden = ['password'];

    public function modules()
    {
        return $this->belongsToMany(
            Module::class,
            'mba_trans_mapping_user_module_tbl',
            'user_id',
            'module_id'
        );
    }
}
