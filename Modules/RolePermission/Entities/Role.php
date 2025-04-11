<?php

namespace Modules\RolePermission\Entities;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends Model
{
    protected $fillable = ['name', 'guard_name'];
}
