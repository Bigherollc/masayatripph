<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static paginate()
 */
class Field extends Model
{
    use HasFactory;

    protected $fillable = [
        'eventId',
        'eventTable',
        'fieldNames',
        'fieldNamesForQr',
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'eventId', 'id');
    }
}
