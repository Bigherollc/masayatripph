<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'template_key',
        'subject',
        'tags',
        'content',
        'status',
    ];

    // protected $casts = [
    //     'tags' => 'array',
    // ];
    public function emailVariableKey(){

    }
}
