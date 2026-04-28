<?php

namespace App\Models;

// app/Models/Module.php

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use HasUuid, SoftDeletes;

    protected $table = 'mba_masterdata_modules_tbl';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'slug',
        'name',
        'is_active'
    ];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'mba_trans_mapping_user_module_tbl',
            'module_id',
            'user_id'
        );
    }
}
