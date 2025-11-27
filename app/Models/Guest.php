<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static paginate()
 */
class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'eventId',
        'firstName',
        'lastName',
        'mobileNo',
        'email',
        'qrCodeString',
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'eventId', 'id');
    }
}
