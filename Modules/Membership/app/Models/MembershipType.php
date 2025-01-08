<?php

namespace Modules\Membership\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// use Modules\Membership\Database\Factories\MembershipTypeFactory;

class MembershipType extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    // protected static function newFactory(): MembershipTypeFactory
    // {
    //     // return MembershipTypeFactory::new();
    // }
}
