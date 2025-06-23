<?php

namespace Modules\Blog\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CategoryPost extends Pivot
{
    /**
     * {@inheritDoc}
     */
    protected $table = 'blog_category_post';

    public $incrementing = true;

    public $timestamps = false;

    /**
     * {@inheritDoc}
     */
    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'post_id' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
