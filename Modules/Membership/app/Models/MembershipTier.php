<?php

namespace Modules\Membership\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Membership\Database\Factories\MembershipTierFactory;

class MembershipTier extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
    	'name', 
    	'description', 
    	'discount_rate', 
    	'points_multiplier', 
    	'permissions'
    ];
    
    protected $casts = [
        'permissions' => 'array',
    ];
    
    // Define constants for tier names
    const BRONZE = 'Bronze';
    const SILVER = 'Silver';
    const GOLD = 'Gold';
    const PLATINUM = 'Platinum';

}
