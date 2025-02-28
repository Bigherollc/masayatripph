<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserType extends Model
{
    use HasFactory;

    protected $table = 'userTypes';

    protected $fillable = [
        'type',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'userTypeId', 'id');
    }

    public function userPermission()
    {
        return $this->hasMany(UserPermission::class, 'userTypeId', 'id');
    }

    public static function superAdmin()
    {
        $userType = UserType::where('type', 'Masaya Admin')->first();

        return $userType->id;
    }

    public static function customer()
    {
        $userType = UserType::where('type', 'Customer')->first();

        return $userType->id;
    }

    public static function diningAdmin()
    {
        $userType = UserType::where('type', 'Dining Admin')->first();

        return $userType->id;
    }
}
