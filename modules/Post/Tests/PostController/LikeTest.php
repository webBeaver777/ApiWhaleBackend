<?php

namespace Modules\Post\Tests\PostController;

use Modules\Post\Models\Post;
use Modules\Post\Tests\PostBase;

class LikeTest extends PostBase
{
    /**
     * Test set like
     */
    public function test_set_like_status_is_200(): void
    {
        $post = Post::all()->random();

        $this
            ->authUserId(400)
            ->post(sprintf('/api/v1/posts/%s/like', $post->id))
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'my_like',
                ],
            ]);
    }
}
