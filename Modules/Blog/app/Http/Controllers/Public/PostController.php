<?php

namespace Modules\Blog\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Inertia\Response;
use Modules\Blog\Models\Category;
use Modules\Blog\Models\Post;
use Modules\Blog\Models\Tag;

class PostController extends Controller
{
    public function index(): Response
    {
        $query = Post::query()
            ->with([
                'categories:id,name,slug',
                'tags:id,name,slug',
            ])
            ->latest();

        $featuredPosts = $query->featured()->get();

        $recentPosts = $query->paginate(12);

        $trendPosts = $query
            ->whereRelation('categories', 'name', 'trends')
            ->take(3)
            ->get();

        return inertia('Blog::Public/Post/Index', [
            'featuredPosts' => $featuredPosts,
            'trendPosts' => $trendPosts,
            'recentPosts' => fn () => $recentPosts,
            'categories' => Category::query()
                ->orderBy('name')
                ->get(),
            'tags' => Tag::query()
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function show(Post $post): Response
    {
        $sessionId = Session::getId();
        $cacheKey = "{$sessionId}.viewed.{$post->id}";

        if (! Cache::has($cacheKey)) {
            Cache::put($cacheKey, true, now()->addHours(6));

            $post->increment('views');
        }

        $post->load([
            'categories',
            'tags',
            'author',
        ]);

        return inertia('Blog::Public/Post/Show', [
            'post' => $post,
            'categories' => Category::query()
                ->orderBy('name')
                ->get(),
            'tags' => Tag::query()
                ->orderBy('name')
                ->get(),
        ]);
    }
}
