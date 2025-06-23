<?php

namespace Modules\Blog\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Inertia\Response;
use Modules\Blog\Models\Category;
use Modules\Blog\Models\Tag;

class TagController extends Controller
{
    public function __invoke(Tag $tag): Response
    {
        $posts = $tag->posts()
            ->with('categories')
            ->paginate(18);

        return inertia('Blog::Public/Tag/Show', [
            'tag' => $tag,
            'posts' => $posts,
            'categories' => Category::query()
                ->orderBy('name')
                ->get(),
            'tags' => Tag::query()
                ->orderBy('name')
                ->get(),
        ]);
    }
}
