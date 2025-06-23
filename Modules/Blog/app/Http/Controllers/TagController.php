<?php

namespace Modules\Blog\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;
use Modules\Blog\Models\Tag;

class TagController extends Controller
{
    public function index(Request $request): Response
    {
        $pages = $request->input('pages', 10);
        $sortBy = $request->input('sort_by', 'name');
        $orderBy = $request->input('order_by', 'asc');

        $tags = Tag::query()
            ->when($request->input('query'), function (Builder $query, string $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy($sortBy, $orderBy)
            ->paginate($pages)
            ->withQueryString();

        return inertia('Blog::Tag/Index', [
            'data' => $tags,
            'request' => $request->all(),
        ]);
    }

    public function create()
    {
        return inertia('Blog::Tag/Form', [
            'tag' => new Tag,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Tag::query()
            ->create($request->validate([
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string','max:255', 'unique:blog_tags,slug'],
            ]));

        return back();
    }

    public function edit(Tag $tag)
    {
        return inertia('Blog::Tag/Form', [
            'tag' => $tag,
        ]);
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $tag->update($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:blog_tags,slug'],
        ]));

        return back();
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return back();
    }
}
