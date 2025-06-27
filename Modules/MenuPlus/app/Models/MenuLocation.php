<?php

namespace Modules\MenuPlus\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'menu_id',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
