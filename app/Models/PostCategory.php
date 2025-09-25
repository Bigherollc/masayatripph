<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostCategory extends Model
{
    protected $table = 'posts_category';
    protected $fillable = ['name','slug'];

    public function posts() {
        return $this->hasMany(Post::class, 'category_id');
    }
}
