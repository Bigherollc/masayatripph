<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    use HasFactory;
    protected $fillable = [
        'site_name',
        'tagline',
        'meta_tags',
        'meta_description',
        'favicon',
        'dark_logo_1',
        'dark_logo_2',
        'light_logo_1',
        'light_logo_2',
    ];
}
