<?php

declare(strict_types=1);

namespace Modules\Post\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Post\Models\Post;
use Modules\Post\Models\PostComment;

class PostCommentFactory extends Factory
{
    protected $model = PostComment::class;

    public function definition(): array
    {
        $post = Post::first();

        return [
            'content' => $this->faker->sentence(),
            'user_id' => 100,
            'post_id' => $post->id,
        ];
    }
}
