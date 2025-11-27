<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomPhoto extends Model
{
    use HasFactory;

    protected $table = 'roomPhotos';

    protected $fillable = [
        'roomId',
        'photo',
        'status',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class, 'roomId', 'id');
    }
}
