<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomImage extends Model
{
    use HasFactory;

    protected $table = 'roomImages';

    protected $fillable = [
        'roomTypeId',
        'imagePath',
        'status',
        'isPrimary',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'roomTypeId', 'id');
    }
}
