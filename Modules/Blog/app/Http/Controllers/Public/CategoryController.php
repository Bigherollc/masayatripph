<?php

namespace Modules\Blog\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Inertia\Response;
use Modules\Blog\Models\Category;
use Modules\Blog\Models\Tag;

class CategoryController extends Controller
{
    public function __invoke(Category $category): Response
    {
        $posts = $category->posts()
            ->with('categories')
            ->paginate(18);

        return inertia('Blog::Public/Category/Show', [
            'category' => $category,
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
