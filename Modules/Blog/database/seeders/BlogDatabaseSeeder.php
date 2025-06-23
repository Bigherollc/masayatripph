<?php

namespace Modules\Blog\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Blog\Models\Category;
use Modules\Blog\Models\Post;
use Modules\Blog\Models\Tag;

class BlogDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::factory()->count(5)->create();

        $tags = Tag::factory()->count(5)->create();

        $posts = Post::factory()->count(5)->create();

        $posts->each(function (Post $post) use ($categories, $tags) {
            $post->categories()->attach($categories->random(random_int(1, 3))->pluck('id'));

            $post->tags()->attach($tags->random(random_int(1, 3))->pluck('id'));
        });
    }
}
