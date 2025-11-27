<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotelId',
        'navBarColor',
        'tabColor',
        'backgroundColor',
        'backgroundImage',
        'fontStyle',
        'logo',
        'banner',
        'status',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }

    public function banner()
    {
        return $this->hasMany(Banner::class, 'settingsId', 'id');
    }
}
