<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $hidden = ['description'];

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'city',
        'country',
        'is_featured',
        'status',
        'share_points',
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


    public function featured_image()
    {
        return $this->hasMany(PostMedia::class, 'post_id', 'id')
            ->where('isPrimary', 1)
            ->select(['id', 'post_id', 'media_type', 'file_path']);
    }

    public function getImageAttribute()
    {
        $image = $this->featured_image()->first();
        return $image ? getImageResource($image->file_path) : null;
    }

    public function ratings()
    {
        return $this->hasMany(PostRating::class);
    }

    public function coverImage()
    {
        return $this->hasOne(PostMedia::class)
            ->where('isPrimary', 0)
            ->select(['id', 'post_id', 'media_type', 'file_path']);
    }
}
