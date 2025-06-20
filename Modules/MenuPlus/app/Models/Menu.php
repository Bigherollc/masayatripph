<?php

namespace Modules\MenuPlus\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menuplus_menus';

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'type',
        'location',
        'order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function elements()
    {
        return $this->hasMany(MenuElement::class);
    }
    public function activeElements()
    {
        //return $this->hasMany(MenuElement::class)->where('active',1);
        return $this->hasMany(MenuElement::class);
    }
}
