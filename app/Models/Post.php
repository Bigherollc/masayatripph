<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'city',
        'country',
        'is_featured',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(PostCategory::class, 'category_id');
    }

    public function media()
    {
        return $this->hasMany(PostMedia::class);
    }

    public function reactions()
    {
        return $this->hasMany(PostReaction::class);
    }
}
