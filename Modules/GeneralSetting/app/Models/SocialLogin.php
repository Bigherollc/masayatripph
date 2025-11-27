<?php

namespace Modules\GeneralSetting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\GeneralSetting\Database\Factories\SocialLoginSettingFactory;

class SocialLogin extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'provider',
        'client_id',
        'client_secret',
        'redirect_url',
        'status',
    ];

    // protected static function newFactory(): SocialLoginSettingFactory
    // {
    //     // return SocialLoginSettingFactory::new();
    // }
}
