<?php

namespace Modules\Blog\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Modules\Blog\Models\Post;

class ToggleFeaturedController extends Controller
{
    public function __invoke(Post $post): RedirectResponse
    {
        $post->update([
            'is_featured' => ! $post->is_featured,
        ]);

        return back();
    }
}
