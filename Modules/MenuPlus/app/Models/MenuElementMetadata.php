<?php

namespace Modules\MenuPlus\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\MenuPlus\Database\Factories\MenuElementMetadataFactory;

class MenuElementMetadata extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_element_id',
        'name',
        'payload',
    ];
}
