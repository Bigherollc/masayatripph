<?php

namespace Modules\MasayaPoints\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\MasayaPoints\Database\Factories\MasayaPointsSettingFactory;

class MasayaPointsSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'points_value',
        'purchase_ratio',
        'signup_reward',
        'first_purchase_reward',
        'exclusive_member_reward',
        'birthday_reward',
        'newsletter_reward',
        'referral_reward',
        'review_reward',
        'sharing_reward',
        'engagement_reward',
    ];
    // protected static function newFactory(): MasayaPointsSettingFactory
    // {
    //     // return MasayaPointsSettingFactory::new();
    // }
}
