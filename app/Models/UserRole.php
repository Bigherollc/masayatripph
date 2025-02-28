<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Dining\Models\Restaurant;

class UserRole extends Model
{
    use HasFactory;

    protected $table = 'userRoles';

    protected $fillable = [
        'userId',
        'roleId',
        'hotelId',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'roleId', 'id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class, 'hotelId', 'id');
    }
}
