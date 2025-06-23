<?php

namespace Modules\Blog\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PostTag extends Pivot
{
    /**
     * {@inheritDoc}
     */
    protected $table = 'blog_post_tag';

    public $incrementing = true;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'post_id' => 'integer',
            'tag_id' => 'integer',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }
}
