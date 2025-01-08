<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomActionHistory extends Model
{
    use HasFactory;

    protected $table = 'roomActionHistories';

    protected $fillable = [
        'hotelId',
        'roomId',
        'userId',
        'action',
        'description',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'roomId', 'id');
    }
}
