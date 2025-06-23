<?php

namespace Modules\Blog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;
use Modules\Blog\Enums\PostStatus;
use Modules\Blog\Enums\PostVisibility;
use Modules\Blog\Http\Requests\PostStoreRequest;
use Modules\Blog\Http\Requests\PostUpdateRequest;
use Modules\Blog\Models\Category;
use Modules\Blog\Models\Post;
use Modules\Blog\Models\Tag;

class PostController extends Controller
{
    public function index(Request $request): Response
    {
        $pages = $request->input('pages', 10);
        $sortBy = $request->input('sort_by', 'title');
        $orderBy = $request->input('order_by', 'asc');

        $posts = Post::query()
            ->with([
                'author:id,first_name,last_name',
            ])
            ->when($request->input('query'), function (Builder $query, string $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->orderBy($sortBy, $orderBy)
            ->paginate($pages)
            ->withQueryString();

        return inertia('Blog::Index', [
            'data' => $posts,
            'request' => $request->all(),
            'statuses' => PostStatus::asOptions(),
        ]);
    }

    public function create(): Response
    {
        return inertia('Blog::Form', [
            'post' => new Post,
            'categories' => Category::query()
                ->orderBy('name')
                ->get(),
            'tags' => Tag::query()
                ->orderBy('name')
                ->get(),
            'statuses' => PostStatus::asOptions(),
            'visibilities' => PostVisibility::asOptions(),
            'authors' => User::query()
                ->select(['id', 'first_name', 'last_name'])
                ->orderBy('first_name')
                ->get(),
        ]);
    }

    public function store(PostStoreRequest $request): RedirectResponse
    {
        // Set the 'publish_at' date based on the post's status.
        // If status is PUBLISHED, use the current date and time.
        // If the status is DRAFT and 'publish_at' is filled, use the 'publish_at' value; otherwise, leave 'publish_at' as null.
        $publishAt = $request->enum('status', PostStatus::class) === PostStatus::PUBLISHED
            ? now()
            : ($request->enum('status', PostStatus::class) === PostStatus::DRAFT && $request->filled('publish_at') ? $request->input('publish_at') : null);

        try {
            $post = Post::query()
                ->create($request->except(['body', 'publish_at', 'categories', 'tags', 'featured_image_path']) + [
                    'body' => clean($request->input('body')),
                    'publish_at' => $publishAt,
                    'featured_image_path' => is_array($request->input('featured_image_path'))
                        ? $request->input('featured_image_path')['media_file_url']
                        : null,
                ]);

            $post->categories()->sync($request->input('categories'));
            $post->tags()->sync($request->input('tags'));
        } catch (Exception $e) {
            // TODO:
        }

        return back();
    }

    public function edit(Post $post): Response
    {
        $post->load([
            'categories',
            'tags',
        ]);

        return inertia('Blog::Form', [
            'post' => $post,
            'categories' => Category::query()
                ->orderBy('name')
                ->get(),
            'tags' => Tag::query()
                ->orderBy('name')
                ->get(),
           'statuses' => PostStatus::asOptions(),
           'visibilities' => PostVisibility::asOptions(),
           'authors' => User::query()
               ->select(['id', 'first_name', 'last_name'])
               ->orderBy('first_name')
               ->get(),
        ]);
    }

    public function update(PostUpdateRequest $request, Post $post): RedirectResponse
    {
        $publishAt = $request->enum('status', PostStatus::class) === PostStatus::PUBLISHED
            ? ($request->filled('publish_at') ? $request->input('publish_at') : now())
            : ($request->filled('publish_at') ? $request->input('publish_at') : null);

        try {
            $post->update($request->except(['body', 'publish_at', 'categories', 'tags', 'featured_image_path']) + [
                'body' => clean($request->input('body')),
                'publish_at' => $publishAt,
                'featured_image_path' => is_array($request->input('featured_image_path'))
                    ? $request->input('featured_image_path')['media_file_url']
                    : $request->input('featured_image_path'),
            ]);

            $post->categories()->sync($request->input('categories'));
            $post->tags()->sync($request->input('tags'));
        } catch (Exception $e) {
            // TODO:
        }

        return back();
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return back();
    }
}
