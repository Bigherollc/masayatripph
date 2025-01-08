<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static paginate()
 */
class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'eventName',
        'eventLocation',
        'eventDate',
        'eventDateEnd',
        'subject',
        'message',
        'bmp',
        'printer',
        'template',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'addedBy', 'id');
    }

    public function guest()
    {
        return $this->hasMany(Guest::class, 'eventId', 'id');
    }
}
