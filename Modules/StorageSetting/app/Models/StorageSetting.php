<?php

namespace Modules\StorageSetting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

// use Modules\StorageSetting\Database\Factories\StorageSettingFactory;

class StorageSetting extends Model
{

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    public static function boot(){
        parent::boot();
        
        // Clear cache when storage settings are created or updated
        self::created(function($model){
            Cache::forget('default_storage_setting');
        });
        
        self::updated(function($model){
            Cache::forget('default_storage_setting');
        });
        
        self::deleted(function($model){
            Cache::forget('default_storage_setting');
        });
    }

    /**
     * Get the default storage disk name
     * 
     * @return string
     */
    public static function getDefaultDisk(): string
    {
        $defaultStorage = self::where('default', 1)->where('active', 1)->first();
        return $defaultStorage ? $defaultStorage->disk : 'public';
    }
}
