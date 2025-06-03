<?php

namespace Modules\RolePermissions\Models;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $fillable = [
    	'name', 
    	'guard_name',
    	'description',
        // 'is_default'
    ];

    const GUARD_NAME = 'admin';

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->guard_name = self::GUARD_NAME;
        });
    }
}
