<?php

namespace Modules\Post\Tests\PostController;

use Modules\Post\Models\Post;
use Modules\Post\Tests\PostBase;

class ShowTest extends PostBase
{
    /**
     * Test post item
     */
    public function test_get_post_card_is_200()
    {
        $post = Post::all()->random();

        $this
            ->get(sprintf('/api/v1/posts/%s', $post->id))
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                ],
            ]);
    }

    public function test_get_post_card_for_user_200()
    {
        $post = Post::all()->random();

        $this
            ->authUserId(100)
            ->get(sprintf('/api/v1/posts/%s', $post->id))
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                ],
            ]);
    }
}
