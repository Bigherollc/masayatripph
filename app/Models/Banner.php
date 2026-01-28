<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'banner',
        'path',
        'status',
        'group_id',
        'page',
        'title',
        'description',
        'btn_text',
        'redirect_url',
    ];
}
