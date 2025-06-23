<?php

namespace Modules\Blog\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;
use Modules\Blog\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request): Response
    {
        $pages = $request->input('pages', 10);
        $sortBy = $request->input('sort_by', 'name');
        $orderBy = $request->input('order_by', 'asc');

        $categories = Category::query()
            ->when($request->input('query'), function (Builder $query, string $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy($sortBy, $orderBy)
            ->paginate($pages)
            ->withQueryString();

        return inertia('Blog::Category/Index', [
            'data' => $categories,
            'request' => $request->all(),
        ]);
    }

    public function create(): Response
    {
        return inertia('Blog::Category/Form', [
            'category' => new Category,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::query()
            ->create($request->validate([
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string','max:255', 'unique:blog_categories,slug'],
            ]));

        return back();
    }

    public function edit(Category $category): Response
    {
        return inertia('Blog::Category/Form', [
            'category' => $category,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:blog_categories,slug'],
        ]));

        return back();
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return back();
    }
}
