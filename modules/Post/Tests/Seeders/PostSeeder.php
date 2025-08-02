<?php

namespace Modules\Post\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Post\Models\Post;
use Modules\Post\Models\PostCategory;

class PostSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        Post::factory()
            ->count(10)
            ->create();

        $categories = PostCategory::all();

        Post::all()->each(function ($post) use ($categories) {
            $post->category()->attach(
                $categories->random()->id
            );
        });
    }
}
