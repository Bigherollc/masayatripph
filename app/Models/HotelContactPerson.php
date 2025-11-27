<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelContactPerson extends Model
{
    use HasFactory;

    protected $table = 'hotelContactPersons';

    protected $fillable = [
        'hotelId',
        'firstName',
        'lastName',
        'contactNumber',
        'email',
        'designation',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }
}
