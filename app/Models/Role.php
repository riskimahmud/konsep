<?php

namespace App\Models;

use App\Models\Uuid;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use Uuid;
    protected $primaryKey   = 'id';
    public    $incrementing = false;
    protected $keyType      = 'string';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'string'
    ];

    public function getPermissionsNames()
    {
        $data = $this->belongsToMany(
            config('permission.models.permission'),
            config('permission.table_names.role_has_permissions'),
            'role_id',
            'permission_id'
        );

        return $data->pluck('name')->implode(', ');
    }
}
