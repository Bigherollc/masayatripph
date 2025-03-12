<?php

namespace Modules\StorageSetting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
        self::creating(function($model){
           $model->driver =  Str::slug($model->name, '-');
        });
        self::updating(function($model){
           $model->driver =  Str::slug($model->name, '-');
        });
    }
}
