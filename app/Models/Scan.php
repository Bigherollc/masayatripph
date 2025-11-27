<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static paginate()
 */
class Scan extends Model
{
    use HasFactory;

    protected $fillable = [
        'eventId',
        'guestId',
        'scanTime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'eventId', 'id');
    }
}
