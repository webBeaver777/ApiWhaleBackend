<?php

declare(strict_types=1);

namespace Modules\Post\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Post\Models\PostAnswerComment;
use Modules\Post\Models\PostComment;

class PostAnswerCommentFactory extends Factory
{
    protected $model = PostAnswerComment::class;

    public function definition(): array
    {
        $postComment = PostComment::first();

        return [
            'content' => $this->faker->sentence(),
            'user_id' => 100,
            'post_comment_id' => $postComment->id,
        ];
    }
}
