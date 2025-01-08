<?php

namespace Modules\Membership\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// use Modules\Membership\Database\Factories\MembershipUserFactory;

class MembershipUser extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    // protected static function newFactory(): MembershipUserFactory
    // {
    //     // return MembershipUserFactory::new();
    // }
}
