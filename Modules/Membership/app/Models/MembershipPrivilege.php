<?php

namespace Modules\Membership\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// use Modules\Membership\Database\Factories\MembershipPrivilegesFactory;

class MembershipPrivilege extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'description',
        'description',
    ];

    // protected static function newFactory(): MembershipPrivilegesFactory
    // {
    //     // return MembershipPrivilegesFactory::new();
    // }
}
