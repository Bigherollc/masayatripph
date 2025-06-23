<?php

namespace Modules\Blog\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Blog\Database\Factories\PostFactory;
use Modules\Blog\Enums\PostStatus;
use Modules\Blog\Enums\PostVisibility;
use Modules\User\Models\User;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Post extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    /**
     * {@inheritDoc}
     */
    protected $guarded = [];

    /**
     * {@inheritDoc}
     */
    protected $table = 'blog_posts';

    /**
     * {@inheritDoc}
     */
    protected function casts(): array
    {
        return [
            'archived_at' => 'datetime',
            'author_id' => 'integer',
            'is_featured' => 'boolean',
            'is_premium' => 'boolean',
            'publish_at' => 'datetime:Y-m-d\TH:i',
            'status' => PostStatus::class,
            'views' => 'integer',
            'visibility' => PostVisibility::class,
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'blog_category_post')->using(CategoryPost::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'blog_post_tag')->using(PostTag::class);
    }

    public function scopeScheduledForPublishing(Builder $query): void
    {
        $query->where('status', PostStatus::DRAFT)
            ->whereNotNull('publish_at')
            ->where('publish_at', '<=', now());
    }

    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    protected static function newFactory(): PostFactory
    {
        return PostFactory::new();
    }

    public function getPermalinkAttribute()
    {
//        return config('app.url') . "/" . $this->permalinkSlug($this->template). "?page-preview=".$this->slug;
        return config('app.url') . "/blog/" . $this->slug;
    }
}
