<?php

namespace Modules\Blog\Console;

use Illuminate\Console\Command;
use Modules\Blog\Enums\PostStatus;
use Modules\Blog\Models\Post;

class PublishScheduledPosts extends Command
{
    protected $signature = 'blog:publish-scheduled-posts';

    protected $description = 'Publishes all blog posts scheduled for release.';

    public function handle(): int
    {
        $this->info('Publishing blog posts...');

        $scheduledPosts = Post::query()
            ->scheduledForPublishing()
            ->update(['status' => PostStatus::PUBLISHED]);

        $this->info($scheduledPosts.' scheduled blog posts have been published.');

        return self::SUCCESS;
    }
}
