<?php

namespace Modules\FileStorage\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\FileStorage\Database\Factories\FileStorageSettingFactory;

class FileStorageSetting extends Model
{
    use HasFactory;


    protected $table = 'file_storage_settings';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'storage',
    ];

    // protected static function newFactory(): FileStorageSettingFactory
    // {
    //     // return FileStorageSettingFactory::new();
    // }
}
