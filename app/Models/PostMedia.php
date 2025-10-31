<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostMedia extends Model
{
    protected $fillable = ['post_id','media_type','file_path','isPrimary','caption','order_index'];

    public function post() {
        return $this->belongsTo(Post::class);
    }
}
