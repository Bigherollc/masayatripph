<?php

namespace Modules\RolePermissions\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    protected $fillable = [
    	'name', 
    	'guard_name',
    	'module',
        // 'description'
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
